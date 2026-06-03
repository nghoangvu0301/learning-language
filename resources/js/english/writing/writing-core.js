/**
 * writing-core.js - ES Module
 * Writing module core - own properties để Alpine spread được
 */

import api from '../../core/api-client.js';

const writingCore = {
    /**
     * Tải danh sách bài học từ API
     */
    async loadWritingLessons(topicId = null) {
        try {
            this.writingLoading = true;
            const data = await api.get('/api/writing/lessons', { topic_id: topicId });
            this.writingLessons = data.lessons || [];
        } catch (e) {
            console.error('loadWritingLessons error:', e);
        } finally {
            this.writingLoading = false;
        }
    },

    /**
     * Tải danh sách chủ đề từ API
     */
    async loadWritingTopics() {
        try {
            const data = await api.get('/api/writing/topics');
            this.writingTopics = data.topics || [];
        } catch (e) {
            console.error('loadWritingTopics error:', e);
        }
    },

    /**
     * Tạo chủ đề mới
     */
    async createWritingTopic() {
        if (!this.writingNewTopicName.trim()) {
            return;
        }

        try {
            const data = await api.post('/api/listening/topics', {
                name: this.writingNewTopicName.trim(),
            });
            await this.loadWritingTopics();
            this.writingNewTopicName = '';
            this.showToast('success', 'Thành công!', 'Đã tạo chủ đề mới');
        } catch (e) {
            console.error('createWritingTopic error:', e);
            this.showToast('error', 'Lỗi kết nối', 'Không thể kết nối đến máy chủ!');
        }
    },

    async startWritingListening() {
        if (!this.writingSelectedLessonId) {
            return;
        }

        await this._startSession('/api/writing/start', {
            lesson_id: this.writingSelectedLessonId,
        });
    },

    async startWritingFree() {
        if (!this.writingFreeText || this.writingFreeText.length < 10) {
            return;
        }

        await this._startSession('/api/writing/start-free', {
            text: this.writingFreeText,
            topic_id: this.writingSelectedTopicId || null,
        });
    },

    async _startSession(url, body) {
        try {
            this.writingLoading = true;

            const data = await api.post(url, body);
            if (!data.success) {
                this.showToast('error', 'Lỗi', data.message || 'Không thể tạo bài viết');
                return;
            }

            this.writingTempId = 'tmp_writing_' + Date.now();
            this.writingSessionId = data.session.id;
            this.writingSegments = data.session.segments || [];
            this.writingTotalBlank = data.session.total_blank || 0;
            this.writingCurrentSegment = 0;
            this.writingScore = 0;
            this.writingCorrectBlank = 0;
            this.writingAnswers = [];
            this.writingShowDetail = false;

            this._initBlanks();
            this._prepareCurrentWords();
            this._updateStats();
            this.currentStep = 'writing-run';

            if (typeof this._saveWritingSnapshot === 'function') {
                this._saveWritingSnapshot();
            }
            if (typeof this._saveWritingState === 'function') {
                this._saveWritingState();
            }

            this.$nextTick(() => {
                const el = document.getElementById('writing-blank-0-0')
                    || document.querySelector('.writing-blank-input');
                if (el) {
                    el.focus();
                    if (typeof el.select === 'function') {
                        el.select();
                    }
                }
            });
        } catch (e) {
            console.error('_startSession error:', e);
            this.showToast('error', 'Lỗi kết nối', 'Không thể kết nối đến máy chủ!');
        } finally {
            this.writingLoading = false;
        }
    },

    _initBlanks() {
        this.writingBlanks = {};

        this.writingSegments.forEach((seg, segIdx) => {
            (seg.blanks || []).forEach(blank => {
                const key = segIdx + '_' + blank.index;
                this.writingBlanks[key] = {
                    userWord: '',
                    color: 'pending',
                };
            });
        });
    },

    _splitWritingWords(text) {
        const rawTokens = String(text || '').split(/(\s+)/);
        const result = [];
        rawTokens.forEach(token => {
            if (token.includes('___')) {
                const match = token.match(/^(___)(.*)$/);
                if (match) {
                    if (match[1]) result.push(match[1]);
                    if (match[2]) result.push(match[2]);
                } else {
                    result.push(token);
                }
            } else {
                result.push(token);
            }
        });
        return result;
    },

    _prepareCurrentWords() {
        const seg = this.writingSegments[this.writingCurrentSegment];
        if (!seg) {
            this.writingCurrentWords = [];
            return;
        }

        this.writingCurrentWords = this._splitWritingWords(seg.text || '');
    },

    _getLocalBlankIndex(wordIndex) {
        const seg = this.writingSegments[this.writingCurrentSegment];
        if (!seg) {
            return -1;
        }

        const tokens = this._splitWritingWords(seg.text || '');
        let blankCount = -1;

        for (let i = 0; i <= wordIndex && i < tokens.length; i++) {
            if (tokens[i] === '___') {
                blankCount++;
            }
        }

        return blankCount;
    },

    _getGlobalBlankIndex(wordIndex) {
        const seg = this.writingSegments[this.writingCurrentSegment];
        if (!seg || !Array.isArray(seg.blanks)) {
            return -1;
        }

        const local = this._getLocalBlankIndex(wordIndex);
        if (local >= 0 && seg.blanks[local]) {
            return seg.blanks[local].index;
        }

        return -1;
    },

    _updateStats() {
        let filled = 0;
        let correct = 0;
        let wrong = 0;

        this.writingSegments.forEach((seg, segIdx) => {
            (seg.blanks || []).forEach(blank => {
                const key = segIdx + '_' + blank.index;
                const data = this.writingBlanks[key];

                if (!data) {
                    return;
                }

                if (data.userWord && data.userWord.trim() !== '') {
                    filled++;
                }

                if (data.color === 'correct') {
                    correct++;
                } else {
                    wrong++;
                }
            });
        });

        this.writingFilledBlanks = filled;
        this.writingCorrectBlanks = correct;
        this.writingWrongBlanks = wrong;
        this.writingRemainingBlanks = Math.max(0, this.writingTotalBlank - filled);
    },

    writingGetBlankValue(wordIndex) {
        const key = this.writingGetBlankKey(wordIndex);
        if (!key) {
            return '';
        }

        this.writingEnsureBlank(wordIndex);
        return this.writingBlanks[key]?.userWord || '';
    },

    writingGetBlankColor(wordIndex) {
        const segIndex = this.writingCurrentSegment;
        const blankIndex = this._getGlobalBlankIndex(wordIndex);
        if (blankIndex < 0) {
            return 'pending';
        }

        const seg = this.writingSegments[segIndex];
        const blank = seg?.blanks?.find(b => b.index === blankIndex);
        if (!blank) {
            return 'pending';
        }

        const key = this.writingGetBlankKey(wordIndex);
        if (!key) {
            return 'pending';
        }

        this.writingEnsureBlank(wordIndex);
        const normalize = (text) => String(text || '').trim().replace(/\s+/g, ' ').toLowerCase();
        const userValue = normalize(this.writingBlanks[key]?.userWord);
        const correctValue = normalize(blank.correct_word);

        if (userValue === '') {
            return 'pending';
        }
        if (userValue === correctValue) {
            return 'correct';
        }
        return 'wrong';
    },

    writingTypingBlank(wordIndex, value) {
        const key = this.writingGetBlankKey(wordIndex);
        if (!key) {
            return;
        }

        this.writingEnsureBlank(wordIndex);

        const segIndex = this.writingCurrentSegment;
        const blankIndex = this._getGlobalBlankIndex(wordIndex);
        if (blankIndex < 0) {
            return;
        }

        const seg = this.writingSegments[segIndex];
        const blank = seg?.blanks?.find(b => b.index === blankIndex);
        if (!blank) {
            return;
        }

        const obj = this.writingBlanks[key];
        obj.userWord = value;

        const normalize = (text) => String(text || '').trim().replace(/\s+/g, ' ').toLowerCase();
        const userValue = normalize(value);
        const correctValue = normalize(blank.correct_word);

        if (userValue === '') {
            obj.color = 'pending';
        } else if (userValue === correctValue) {
            obj.color = 'correct';
        } else {
            obj.color = 'wrong';
        }

        this._updateStats();
        if (typeof this._saveWritingState === 'function') {
            this._saveWritingState();
        }
    },

    writingValidateBlank(wordIndex) {
        const key = this.writingGetBlankKey(wordIndex);
        if (!key) {
            return;
        }

        const segIndex = this.writingCurrentSegment;
        const blankIndex = this._getGlobalBlankIndex(wordIndex);
        if (blankIndex < 0) {
            return;
        }

        const seg = this.writingSegments[segIndex];
        const blank = seg?.blanks?.find(b => b.index === blankIndex);
        if (!blank) {
            return;
        }

        this.writingEnsureBlank(wordIndex);
        const obj = this.writingBlanks[key];
        const normalize = (text) => String(text || '').trim().replace(/\s+/g, ' ').toLowerCase();
        const userValue = normalize(obj.userWord);
        const correctValue = normalize(blank.correct_word);

        if (userValue === '') {
            obj.color = 'pending';
        } else if (userValue === correctValue) {
            obj.color = 'correct';
        } else {
            obj.color = 'wrong';
        }

        this._updateStats();
        if (typeof this._saveWritingState === 'function') {
            this._saveWritingState();
        }
    },

    writingUpdateBlank(wordIndex, value) {
        const key = this.writingGetBlankKey(wordIndex);
        if (!key) {
            return;
        }

        const segIndex = this.writingCurrentSegment;
        const blankIndex = this._getGlobalBlankIndex(wordIndex);
        if (blankIndex < 0) {
            return;
        }

        const seg = this.writingSegments[segIndex];
        const blank = seg?.blanks?.find(b => b.index === blankIndex);
        if (!blank) {
            return;
        }

        if (!this.writingBlanks[key]) {
            this.writingBlanks[key] = { userWord: '', color: 'wrong' };
        }

        const obj = this.writingBlanks[key];
        obj.userWord = value;

        if (value.trim() === '') {
            obj.color = 'pending';
        } else if (value.toLowerCase().trim() === String(blank.correct_word || '').toLowerCase()) {
            obj.color = 'correct';
        } else {
            obj.color = 'wrong';
        }

        this._updateStats();
        if (typeof this._saveWritingState === 'function') {
            this._saveWritingState();
        }
    },

    writingNextBlank(event) {
        const inputs = Array.from(document.querySelectorAll('.writing-blank-input'));
        const idx = inputs.indexOf(event.target);

        if (idx !== -1 && idx < inputs.length - 1) {
            inputs[idx + 1].focus();
            if (typeof inputs[idx + 1].select === 'function') {
                inputs[idx + 1].select();
            }
        }
    },

    nextWritingSegment() {
        if (this.writingCurrentSegment >= this.writingSegments.length - 1) {
            return;
        }

        this.writingCurrentSegment++;
        this._prepareCurrentWords();
        if (typeof this._saveWritingState === 'function') {
            this._saveWritingState();
        }

        this.$nextTick(() => {
            const el = document.getElementById(`writing-blank-${this.writingCurrentSegment}-0`)
                || document.querySelector('.writing-blank-input');
            if (el) {
                el.focus();
                if (typeof el.select === 'function') {
                    el.select();
                }
            }
        });
    },

    prevWritingSegment() {
        if (this.writingCurrentSegment <= 0) {
            return;
        }

        this.writingCurrentSegment--;
        this._prepareCurrentWords();
        if (typeof this._saveWritingState === 'function') {
            this._saveWritingState();
        }

        this.$nextTick(() => {
            const el = document.getElementById(`writing-blank-${this.writingCurrentSegment}-0`)
                || document.querySelector('.writing-blank-input');
            if (el) {
                el.focus();
                if (typeof el.select === 'function') {
                    el.select();
                }
            }
        });
    },

    speakWritingSegment() {
        const seg = this.writingSegments[this.writingCurrentSegment];
        if (!seg?.original) {
            return;
        }

        if (!('speechSynthesis' in window)) {
            return;
        }

        if (window.speechSynthesis.speaking) {
            window.speechSynthesis.cancel();
            this.writingSpeechPlaying = false;
            return;
        }

        const utterance = new SpeechSynthesisUtterance(seg.original);
        utterance.lang = 'en-US';
        utterance.rate = window.vocabSpeech?.speechRate || 1;

        if (window.vocabSpeech?.speechVoice) {
            utterance.voice = window.vocabSpeech.speechVoice;
        }

        utterance.onstart = () => {
            this.writingSpeechPlaying = true;
        };

        utterance.onend = () => {
            this.writingSpeechPlaying = false;
        };

        utterance.onerror = () => {
            this.writingSpeechPlaying = false;
        };

        window.speechSynthesis.speak(utterance);
    },

    async submitWriting() {
        if (this.writingRemainingBlanks > 0) {
            const confirmed = confirm(
                `⚠️ Bạn còn ${this.writingRemainingBlanks} ô trống chưa điền.\n` +
                `Đã điền: ${this.writingFilledBlanks}/${this.writingTotalBlank}\n` +
                `Đúng: ${this.writingCorrectBlanks} | Sai: ${this.writingWrongBlanks}\n\n` +
                `Vẫn nộp bài?`
            );

            if (!confirmed) {
                return;
            }
        }

        try {
            this.writingSaving = true;

            const answers = [];
            this.writingSegments.forEach((seg, segIdx) => {
                (seg.blanks || []).forEach(blank => {
                    const key = segIdx + '_' + blank.index;
                    answers.push({
                        segment_index: segIdx,
                        blank_index: blank.index,
                        user_word: this.writingBlanks[key]?.userWord || '',
                    });
                });
            });

            const data = await api.post('/api/writing/submit', {
                session_id: this.writingSessionId,
                answers,
            });

            this.writingScore = data.score || 0;
            this.writingTotalBlank = data.total_blank || 0;
            this.writingCorrectBlank = data.correct_blank || 0;
            this.writingAnswers = data.detail || [];
            this.writingShowDetail = false;
            this.currentStep = 'writing-result';
        } catch (e) {
            console.error('submitWriting error:', e);
            this.showToast('error', 'Lỗi kết nối', 'Không thể kết nối đến máy chủ!');
        } finally {
            this.writingSaving = false;
        }
    },

    getWritingSegmentWords(segment, segIndex) {
        if (!segment?.original) {
            return [];
        }

        const words = String(segment.original).split(/\s+/);
        const result = [];
        let blankPos = 0;

        words.forEach(rawWord => {
            const cleanWord = rawWord.replace(/[^a-zA-Z\'-]/g, '').toLowerCase();
            const blank = Array.isArray(segment.blanks) && blankPos < segment.blanks.length
                ? segment.blanks[blankPos]
                : null;

            const isBlank = blank && cleanWord === String(blank.correct_word || '').toLowerCase();

            if (isBlank) {
                const answer = Array.isArray(this.writingAnswers)
                    ? this.writingAnswers.find(a =>
                        a.segment_index === segIndex &&
                        a.blank_index === blank.index
                    )
                    : null;

                result.push({
                    word: rawWord,
                    isBlank: true,
                    isCorrect: answer ? Boolean(answer.is_correct) : false,
                    userWord: answer ? (answer.user_word || '') : '',
                    correctWord: blank.correct_word,
                });

                blankPos++;
            } else {
                result.push({
                    word: rawWord,
                    isBlank: false,
                });
            }
        });

        return result;
    },

    async clearWritingHistory() {
        if (!confirm('Bạn có chắc muốn xóa các bài luyện viết đang hiển thị?')) {
            return;
        }

        try {
            this.writingLoading = true;

            const data = await api.post('/api/writing/history/clear', {
                type: this.writingFilterType || null,
                topic_id: this.writingFilterTopicId || null,
            });

            this.showToast('success', 'Thành công!', data.message);
            await this.loadWritingHistory(this.writingFilterType, this.writingFilterTopicId);
        } catch (e) {
            console.error('clearWritingHistory error:', e);
            this.showToast('error', 'Lỗi kết nối', 'Không thể kết nối đến máy chủ!');
        } finally {
            this.writingLoading = false;
        }
    },

    async loadWritingHistory(type = '', topicId = '') {
        try {
            this.writingLoading = true;

            const data = await api.get('/api/writing/history', {
                type: type || null,
                topic_id: topicId || null,
            });

            this.writingHistory = data.sessions || [];
        } catch (e) {
            console.error('loadWritingHistory error:', e);
        } finally {
            this.writingLoading = false;
        }
    },

    async loadWritingSessionDetail(sessionId) {
        try {
            this.writingLoading = true;

            const data = await api.get('/api/writing/session/' + sessionId);

            const s = data.session;
            let masked = s.masked_content;

            if (typeof masked === 'string') {
                try {
                    masked = JSON.parse(masked);
                } catch (e) {
                    masked = [];
                }
            }

            this.writingSegments = Array.isArray(masked) ? masked : [];
            this.writingScore = s.score || 0;
            this.writingTotalBlank = s.total_blank || 0;
            this.writingCorrectBlank = s.correct_blank || 0;
            this.writingAnswers = Array.isArray(s.answers) ? s.answers : [];
            this.writingCurrentSegment = 0;
            this.writingShowDetail = true;
            this.currentStep = 'writing-result';
        } catch (e) {
            console.error('loadWritingSessionDetail error:', e);
        } finally {
            this.writingLoading = false;
        }
    },
};

export default writingCore;
window.writingCore = writingCore;