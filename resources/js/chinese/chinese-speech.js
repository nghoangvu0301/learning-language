// modules/chinese-speech.js
// ─────────────────────────────────────────────
// PHÁT ÂM TIẾNG TRUNG
// ─────────────────────────────────────────────

window.chineseSpeech = {
    continuousInterval: null,

    toggleAutoSpeak() {
        this.autoSpeak = !this.autoSpeak;
        if (this.autoSpeak) {
            this.showToast('info', 'Âm thanh', 'Đã bật tự động đọc từ vựng');
            this.speakCurrentQuestion();
        } else {
            this.showToast('info', 'Âm thanh', 'Đã tắt tự động đọc từ vựng');
            if (this.continuousReading) {
                this.toggleContinuousReading();
            }
        }
    },

    speakChinese(text) {
        const utterance = new SpeechSynthesisUtterance(text);
        utterance.lang = 'zh-CN';
        utterance.rate = 0.85;
        
        if (this.speechVoice) {
            utterance.voice = this.speechVoice;
        }
        
        window.speechSynthesis.speak(utterance);
    },

    speakCurrentQuestion() {
        const q = this.currentQuestion || this.exerciseQuestions?.[this.currentQuestionIndex];
        if (!q) return;

        let textToSpeak = '';
        const type = this.exerciseSessionType;

        if (['hanzi_meaning', 'hanzi_pinyin'].includes(type)) {
            textToSpeak = q.prompt;
        } else if (type === 'tone') {
            textToSpeak = q.prompt.replace(/\(.*\)/, '').trim();
        } else if (['meaning_hanzi', 'pinyin_hanzi'].includes(type)) {
            textToSpeak = q.expected;
        } else if (type === 'radical') {
            textToSpeak = q.prompt;
        }

        if (textToSpeak) {
            this.speakChinese(textToSpeak);
        }
    },

    autoSpeakCurrentQuestion() {
        if (!this.autoSpeak) return;
        if (this.continuousReading) return;
        this.speakCurrentQuestion();
    },

    toggleContinuousReading() {
        if (!this.autoSpeak) {
            this.showToast('warning', 'Bật tự động phát âm trước', 'Vui lòng bật tự động phát âm để dùng chức năng này', 2000);
            return;
        }

        this.continuousReading = !this.continuousReading;

        if (this.continuousReading) {
            this.startContinuousReading();
            this.showToast('success', 'Đã bật', 'Sẽ đọc liên tục mỗi câu (3 giây/lần)', 2000);
        } else {
            this.stopContinuousReading();
            this.showToast('info', 'Đã tắt', 'Chỉ đọc 1 lần khi chuyển câu', 2000);
        }
    },

    startContinuousReading() {
        if (this.continuousInterval) {
            clearInterval(this.continuousInterval);
            this.continuousInterval = null;
        }

        this.speakCurrentQuestion();

        this.continuousInterval = setInterval(() => {
            if (this.continuousReading && this.autoSpeak) {
                this.speakCurrentQuestion();
            } else {
                this.continuousReading = false;
                this.stopContinuousReading();
            }
        }, 3000);
    },

    stopContinuousReading() {
        if (this.continuousInterval) {
            clearInterval(this.continuousInterval);
            this.continuousInterval = null;
        }
    },

    openGoogleTranslatePopup(word) {
        window.coreSpeech.translatePopup(word, 'zh-CN', 'vi');
    }
};