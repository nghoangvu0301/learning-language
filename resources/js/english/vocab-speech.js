// modules/vocab-speech.js
// ─────────────────────────────────────────────
// PHÁT ÂM - ĐƠN GIẢN HOÁ + ĐỌC LIÊN TỤC
// ─────────────────────────────────────────────

window.vocabSpeech = {
    // Cache phiên âm (từ dữ liệu đã được backend cung cấp)
    pronunciationCache: {},
    
    continuousReading: false,
    continuousInterval: null,

    /**
     * Phát âm một từ/câu tiếng Anh
     * @param {string} word - Nội dung cần phát âm
     */
    speakWord(word) {
        if (!word) return;
        if (!this.speechEnabled) return;
        
        const utterance = new SpeechSynthesisUtterance(word);
        utterance.lang = 'en-US';
        utterance.rate = 0.9;
        
        if (this.speechVoice) {
            utterance.voice = this.speechVoice;
        }
        
        window.speechSynthesis.speak(utterance);
    },

    /**
     * Bật/tắt chế độ tự động phát âm
     */
    toggleAutoSpeak() {
        this.speechEnabled = !this.speechEnabled;
        const msg = this.speechEnabled ? 'Đã bật tự động phát âm' : 'Đã tắt tự động phát âm';
        if (typeof this.showToast === 'function') {
            this.showToast('info', msg, '', 2000);
        }
        
        if (!this.speechEnabled && this.continuousReading) {
            this.toggleContinuousReading();
        }
    },

    /**
     * Tự động phát âm câu hỏi hiện tại
     */
    async autoSpeakCurrentQuestion() {
        if (!this.speechEnabled) return;
        
        if (this.continuousReading) return;
        
        const currentQuestion = this.exerciseQuestions?.[this.currentQuestionIndex];
        if (!currentQuestion) return;
        
        const prompt = currentQuestion.prompt;
        const isEnglish = /[a-zA-Z]/.test(prompt);
        
        if (isEnglish) {
            this.displayPronunciationForCurrentQuestion();
            
            setTimeout(() => {
                this.speakWord(prompt);
            }, 300);
        }
    },

    /**
     * Bật/tắt đọc liên tục
     */
    toggleContinuousReading() {
        if (!this.speechEnabled) {
            this.showToast('warning', 'Bật tự động phát âm trước', 'Vui lòng bật tự động phát âm để dùng chức năng này', 2000);
            return;
        }
        
        this.continuousReading = !this.continuousReading;
        
        if (this.continuousReading) {
            this.startContinuousReading();
            if (typeof this.showToast === 'function') {
                this.showToast('success', 'Đã bật', 'Sẽ đọc liên tục mỗi câu (3 giây/lần)', 2000);
            }
        } else {
            this.stopContinuousReading();
            if (typeof this.showToast === 'function') {
                this.showToast('info', 'Đã tắt', 'Chỉ đọc 1 lần khi chuyển câu', 2000);
            }
        }
    },
    
    /**
     * Bắt đầu đọc liên tục
     */
    startContinuousReading() {
        if (this.continuousInterval) {
            clearInterval(this.continuousInterval);
            this.continuousInterval = null;
        }
        
        this.speakCurrentQuestion();
        
        this.continuousInterval = setInterval(() => {
            if (this.continuousReading && this.speechEnabled) {
                this.speakCurrentQuestion();
            } else if (this.continuousReading && !this.speechEnabled) {
                this.continuousReading = false;
                this.stopContinuousReading();
            }
        }, 3000);
    },
    
    /**
     * Dừng đọc liên tục
     */
    stopContinuousReading() {
        if (this.continuousInterval) {
            clearInterval(this.continuousInterval);
            this.continuousInterval = null;
        }
    },
    
    /**
     * Đọc câu hỏi hiện tại
     */
    speakCurrentQuestion() {
        const currentQuestion = this.exerciseQuestions?.[this.currentQuestionIndex];
        if (!currentQuestion) return;
        
        const prompt = currentQuestion.prompt;
        const isEnglish = /[a-zA-Z]/.test(prompt);
        
        if (isEnglish) {
            this.speakWord(prompt);
        }
    },

    /**
     * Hiển thị phiên âm cho câu hỏi hiện tại
     */
    displayPronunciationForCurrentQuestion() {
        const currentQuestion = this.exerciseQuestions?.[this.currentQuestionIndex];
        if (!currentQuestion) return;
        
        if (currentQuestion.pronunciation) return;
        
        if (!currentQuestion.pronunciation) {
            console.log('Không có phiên âm cho:', currentQuestion.prompt);
        }
    },

    /**
     * Lấy nhãn loại từ hiển thị
     */
    getTypeLabel(type) {
        const types = {
            'noun': 'Danh từ',
            'pron': 'Đại từ',
            'pronoun': 'Đại từ',
            'verb': 'Động từ',
            'aux': 'Trợ động từ',
            'auxiliary': 'Trợ động từ',
            'adj': 'Tính từ',
            'adjective': 'Tính từ',
            'adv': 'Trạng từ',
            'adverb': 'Trạng từ',
            'prep': 'Giới từ',
            'preposition': 'Giới từ',
            'conj': 'Liên từ',
            'conjunction': 'Liên từ',
            'det': 'Từ hạn định',
            'determiner': 'Từ hạn định',
            'article': 'Mạo từ',
            'interj': 'Thán từ',
            'interjection': 'Thán từ',
            'phrasal_verb': 'Cụm động từ',
            'phrasal verb': 'Cụm động từ',
            'idiom': 'Thành ngữ',
            'phrase': 'Cụm từ'
        };
        return types[type?.toLowerCase()] || ` ${type || 'Từ vựng'}`;
    },

    getTypeLabelStyle(type) {
        const t = type?.toLowerCase();
        const styles = {
            'noun': 'background-color: rgba(59, 130, 246, 0.2); color: #93c5fd;',
            'pron': 'background-color: rgba(139, 92, 246, 0.2); color: #c4b5fd;',
            'pronoun': 'background-color: rgba(139, 92, 246, 0.2); color: #c4b5fd;',
            'verb': 'background-color: rgba(34, 197, 94, 0.2); color: #86efac;',
            'aux': 'background-color: rgba(132, 204, 22, 0.2); color: #bef264;',
            'auxiliary': 'background-color: rgba(132, 204, 22, 0.2); color: #bef264;',
            'adj': 'background-color: rgba(168, 85, 247, 0.2); color: #d8b4fe;',
            'adjective': 'background-color: rgba(168, 85, 247, 0.2); color: #d8b4fe;',
            'adv': 'background-color: rgba(245, 158, 11, 0.2); color: #fcd34d;',
            'adverb': 'background-color: rgba(245, 158, 11, 0.2); color: #fcd34d;',
            'prep': 'background-color: rgba(20, 184, 166, 0.2); color: #5eead4;',
            'preposition': 'background-color: rgba(20, 184, 166, 0.2); color: #5eead4;',
            'conj': 'background-color: rgba(234, 179, 8, 0.2); color: #fde047;',
            'conjunction': 'background-color: rgba(234, 179, 8, 0.2); color: #fde047;',
            'det': 'background-color: rgba(6, 182, 212, 0.2); color: #67e8f9;',
            'determiner': 'background-color: rgba(6, 182, 212, 0.2); color: #67e8f9;',
            'article': 'background-color: rgba(56, 189, 248, 0.2); color: #7dd3fc;',
            'interj': 'background-color: rgba(244, 63, 94, 0.2); color: #fda4af;',
            'interjection': 'background-color: rgba(244, 63, 94, 0.2); color: #fda4af;',
            'phrasal_verb': 'background-color: rgba(139, 92, 246, 0.2); color: #c4b5fd;',
            'phrasal verb': 'background-color: rgba(139, 92, 246, 0.2); color: #c4b5fd;',
            'idiom': 'background-color: rgba(236, 72, 153, 0.2); color: #f9a8d4;',
            'phrase': 'background-color: rgba(148, 163, 184, 0.2); color: #cbd5e1;'
        };
        return styles[t] || 'background-color: rgba(148, 163, 184, 0.2); color: #cbd5e1;';
    },

    /**
     * Mở popup Google Dịch
     * @param {string} word - Từ cần tra
     */
    openGoogleTranslatePopup(word) {
        window.coreSpeech.translatePopup(word, 'en', 'vi');
    },

    /**
     * Tải trước giọng đọc
     */
    preloadSpeechVoice() {
        window.coreSpeech.preloadVoice('en-US');
    }
};