// modules/exercise/exercise-fill.js
// ─────────────────────────────────────────────
// BÀI TẬP ĐIỀN TỪ - TIẾNG ANH (XỬ LÝ PHÍA CLIENT)
// ─────────────────────────────────────────────

window.exerciseFill = {
    confirmFillAnswer() {
        if (!this.currentFillAnswer || this.currentFillAnswer.trim() === '') {
            this.showToast('warning', 'Chưa nhập đáp án', 'Vui lòng nhập câu trả lời của bạn!', 1000);
            return;
        }
        if (this.fillAnswered) return;

        const q = this.currentQuestion || this.exerciseQuestions[this.currentQuestionIndex];
        if (!q) return;

        const answer = this.currentFillAnswer.trim();
        this.userAnswers[q.temp_key] = answer;
        this.fillAnswered = true;

        const expected = q.expected || '';
        const normalizedAnswer = answer.toLowerCase().replace(/\s+/g, '');
        
        let isCorrect = false;
        const alternatives = expected ? expected.split(/[,;\n]+/).map(s => s.replace(/\s+/g, '').toLowerCase()) : [];
        isCorrect = alternatives.includes(normalizedAnswer);

        this.isFillCorrect = isCorrect;
        this.fillScoringDetail = null;

        this._persistState();
    },

    _resetFillUI() {
        this.fillAnswered = false;
        this.currentFillAnswer = '';
        this.isFillCorrect = false;
        this.fillScoringDetail = null;
    },

    _restoreFillQuestion() {
        const q = this.currentQuestion || this.exerciseQuestions[this.currentQuestionIndex];
        if (!q) return;

        const saved = this.userAnswers[q.temp_key];
        if (saved !== undefined) {
            this.currentFillAnswer = saved;
            this.fillAnswered = true;
            
            const expected = q.expected;
            const normalizedAnswer = saved.toLowerCase().replace(/\s+/g, '');
            let isCorrect = false;
            const alternatives = expected.split(/[,;\n]+/).map(s => s.replace(/\s+/g, '').toLowerCase());
            isCorrect = alternatives.includes(normalizedAnswer);
            
            this.isFillCorrect = isCorrect;
            this.fillScoringDetail = null;
        } else {
            this.currentFillAnswer = '';
            setTimeout(() => {
                const input = document.getElementById('fill-answer-input');
                if (input && !input.disabled) {
                    input.focus();
                }
            }, 150);
        }
    }
};