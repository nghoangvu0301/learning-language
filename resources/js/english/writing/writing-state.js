/**
 * writing-state.js - ES Module
 * Trạng thái module Writing + các method riêng (để Alpine spread được)
 */

const writingState = {
    writingStep: 'options',
    currentStep: null,

    writingType: 'listening',
    writingLessons: [],
    writingTopics: [],
    writingNewTopicName: '',
    writingSelectedLessonId: null,
    writingSelectedTopicId: null,
    writingFreeText: '',

    writingSessionId: null,
    writingTempId: null,
    writingSegments: [],
    writingCurrentSegment: 0,
    writingCurrentWords: [],
    writingBlanks: {},
    writingTotalBlank: 0,
    writingFilledBlanks: 0,
    writingCorrectBlanks: 0,
    writingWrongBlanks: 0,
    writingRemainingBlanks: 0,
    writingLoading: false,
    writingSaving: false,
    writingSpeechPlaying: false,

    writingScore: 0,
    writingCorrectBlank: 0,
    writingAnswers: [],
    writingShowDetail: false,

    writingHistory: [],
    writingFilterType: '',
    writingFilterTopicId: '',

    writingGetBlankIndex(wordIndex) {
        const seg = this.writingSegments[this.writingCurrentSegment];
        if (!seg || !Array.isArray(seg.blanks)) {
            return -1;
        }

        const tokens = this._splitWritingWords(seg.text || '');
        let blankCounter = -1;

        for (let i = 0; i <= wordIndex && i < tokens.length; i++) {
            if (tokens[i] === '___') {
                blankCounter++;
            }
        }

        return blankCounter;
    },

    writingGetBlankKey(wordIndex) {
        const blankIndex = this.writingGetBlankIndex(wordIndex);
        if (blankIndex < 0) {
            return null;
        }
        return `${this.writingCurrentSegment}_${blankIndex}`;
    },

    writingEnsureBlank(wordIndex) {
        const key = this.writingGetBlankKey(wordIndex);
        if (!key) {
            return null;
        }
        if (!this.writingBlanks[key]) {
            this.writingBlanks[key] = { userWord: '', color: 'wrong' };
        }
        return key;
    },

    goToWritingOptions() {
        if (typeof this.resetWritingState === 'function') {
            this.resetWritingState();
        }

        this.writingType = 'listening';
        this.currentStep = 'writing-options';
    },

    _getWritingTempId() {
        if (!this.writingTempId) {
            this.writingTempId = 'tmp_writing_' + Date.now();
        }
        return this.writingTempId;
    },

    _saveWritingSnapshot() {
        const tempId = this._getWritingTempId();
        const snapshot = {
            tempId,
            sessionId: this.writingSessionId,
            writingType: this.writingType,
            topicId: this.writingSelectedTopicId || null,
            segments: this.writingSegments || [],
            totalBlank: this.writingTotalBlank,
            language: 'english',
            module: 'writing',
            createdAt: new Date().toISOString(),
        };

        localStorage.setItem(`writing_snapshot_${tempId}`, JSON.stringify(snapshot));
    },

    _saveWritingState() {
        const tempId = this.writingTempId;
        if (!tempId) return;

        localStorage.setItem(`writing_state_${tempId}`, JSON.stringify({
            tempId,
            currentSegment: this.writingCurrentSegment,
            writingBlanks: this.writingBlanks,
            writingFilledBlanks: this.writingFilledBlanks,
            writingCorrectBlanks: this.writingCorrectBlanks,
            writingWrongBlanks: this.writingWrongBlanks,
            writingRemainingBlanks: this.writingRemainingBlanks,
            savedAt: new Date().toISOString(),
        }));
    },

    _clearWritingCache(tempId) {
        if (!tempId) return;
        localStorage.removeItem(`writing_snapshot_${tempId}`);
        localStorage.removeItem(`writing_state_${tempId}`);
    },

    saveWritingCache() { this._saveWritingState(); },

    restoreWritingFromHash(tempId) {
        if (!tempId || !tempId.startsWith('tmp_writing_')) {
            this.currentStep = 'writing-options';
            if (typeof this.clearHash === 'function') this.clearHash();
            return;
        }

        const snapRaw = localStorage.getItem(`writing_snapshot_${tempId}`);
        const stateRaw = localStorage.getItem(`writing_state_${tempId}`);

        if (!snapRaw || !stateRaw) {
            this.currentStep = 'writing-options';
            if (typeof this.clearHash === 'function') this.clearHash();
            return;
        }

        try {
            const snapshot = JSON.parse(snapRaw);
            const state = JSON.parse(stateRaw);

            if (snapshot.language !== 'english' || snapshot.module !== 'writing') {
                this.currentStep = 'writing-options';
                if (typeof this.clearHash === 'function') this.clearHash();
                return;
            }

            const hoursDiff = (Date.now() - new Date(snapshot.createdAt)) / 3600000;
            if (hoursDiff >= 24) {
                this._clearWritingCache(tempId);
                this.currentStep = 'writing-options';
                if (typeof this.clearHash === 'function') this.clearHash();
                return;
            }

            this.writingTempId = tempId;
            this.writingSessionId = snapshot.sessionId;
            this.writingType = snapshot.writingType || 'listening';
            this.writingSelectedTopicId = snapshot.topicId || null;
            this.writingTotalBlank = snapshot.totalBlank || 0;
            this.writingCurrentSegment = state.currentSegment || 0;
            this.writingBlanks = state.writingBlanks || {};
            this.writingSegments = Array.isArray(snapshot.segments) ? snapshot.segments : [];
            this._prepareCurrentWords();
            this._updateStats();
            this.currentStep = 'writing-run';

            this.$nextTick(() => {
                const el = document.getElementById(`writing-blank-${this.writingCurrentSegment}-0`)
                    || document.querySelector('.writing-blank-input');
                if (el) {
                    el.focus();
                }
            });
        } catch (e) {
            console.error('restoreWritingFromHash error:', e);
            this.currentStep = 'writing-options';
            if (typeof this.clearHash === 'function') this.clearHash();
        }
    },

    _splitWritingWords(text) {
        return String(text || '').split(/(\s+)/);
    },

    resetWritingState() {
        this.writingStep = 'options';
        this.writingType = 'listening';
        this.writingLessons = [];
        this.writingTopics = [];
        this.writingNewTopicName = '';
        this.writingSelectedLessonId = null;
        this.writingSelectedTopicId = null;
        this.writingFreeText = '';
        this.writingSessionId = null;
        this.writingTempId = null;
        this.writingSegments = [];
        this.writingCurrentSegment = 0;
        this.writingCurrentWords = [];
        this.writingBlanks = {};
        this.writingAnswers = [];
        this.writingScore = 0;
        this.writingTotalBlank = 0;
        this.writingCorrectBlank = 0;
        this.writingFilledBlanks = 0;
        this.writingCorrectBlanks = 0;
        this.writingWrongBlanks = 0;
        this.writingRemainingBlanks = 0;
        this.writingShowDetail = false;
        this.writingSpeechPlaying = false;
        this.writingHistory = [];
        this.writingFilterType = '';
        this.writingFilterTopicId = '';
        this.writingLoading = false;
        this.writingSaving = false;
    },
};

export default writingState;
window.writingState = writingState;