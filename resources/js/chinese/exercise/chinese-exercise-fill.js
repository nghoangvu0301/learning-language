// modules/chinese-exercise/chinese-exercise-fill.js
// ─────────────────────────────────────────────
// FILL EXERCISE - CHINESE (CLIENT-FIRST)
// ─────────────────────────────────────────────

window.chineseExerciseFill = {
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

        // Perform basic client-side check for immediate UI feedback.
        // The server will do the final scoring.
        const expected = q.expected || '';
        const normalizedAnswer = answer.toLowerCase().replace(/\s+/g, '');
        
        let isCorrect = false;
        
        if (this.exerciseSessionType === 'hanzi_meaning') {
            const alternatives = expected ? expected.split(/[,;\n]+/).map(s => s.trim().toLowerCase()) : [];
            isCorrect = alternatives.includes(answer.toLowerCase().trim());
            // Note: Since AI grades this on backend, client-side might show incorrect
            // for synonymous answers, but it will be corrected on submit.
            // This is a known limitation of client-first architecture for AI grading.
        } else {
            const alternatives = expected ? expected.split(/[,;\n]+/).map(s => s.replace(/\s+/g, '').toLowerCase()) : [];
            isCorrect = alternatives.includes(normalizedAnswer);
        }

        this.isFillCorrect = isCorrect;
        this.fillScoringDetail = null;

        this._persistState();
    },

    _initFillKeyboard() {
        const q = this.currentQuestion || this.exerciseQuestions?.[this.currentQuestionIndex];
        if (!q) {
            this.currentFillKeyboardKeys = [];
            return;
        }

        const expected = q.expected || '';
        // Tách các ký tự Hán tự/Bộ thủ
        const targetChars = Array.from(expected).map(c => c.trim()).filter(c => c.length > 0);
        
        // Tạo các từ gây nhiễu từ kho Hán tự phổ biến
        const distractorsPool = Array.from("的一是在不了有和人这中大们来上个地到以国子时要会出也得里后自家着下常多天年动用生分行学法于已知名好水火土金木心手口目日月山石田");
        const distractors = distractorsPool
            .filter(c => !targetChars.includes(c) && c.trim().length > 0)
            .sort(() => 0.5 - Math.random())
            .slice(0, Math.max(4, 12 - targetChars.length)); // Giữ tổng số phím khoảng 12-16 phím

        // Trộn chung và xáo trộn
        const combined = [...targetChars, ...distractors];
        for (let i = combined.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [combined[i], combined[j]] = [combined[j], combined[i]];
        }

        this.currentFillKeyboardKeys = combined;
    },

    _resetFillUI() {
        this.fillAnswered = false;
        this.currentFillAnswer = '';
        this.isFillCorrect = false;
        this.fillScoringDetail = null;
        this._initFillKeyboard();
    },

    _restoreFillQuestion() {
        const q = this.currentQuestion || this.exerciseQuestions[this.currentQuestionIndex];
        if (!q) return;

        this._initFillKeyboard();

        const saved = this.userAnswers[q.temp_key];
        if (saved !== undefined) {
            this.currentFillAnswer = saved;
            this.fillAnswered = true;
            
            const expected = q.expected;
            const normalizedAnswer = saved.toLowerCase().replace(/\s+/g, '');
            let isCorrect = false;
            
            if (this.exerciseSessionType === 'hanzi_meaning') {
                const alternatives = expected.split(/[,;\n]+/).map(s => s.trim().toLowerCase());
                isCorrect = alternatives.includes(saved.toLowerCase().trim());
            } else {
                const alternatives = expected.split(/[,;\n]+/).map(s => s.replace(/\s+/g, '').toLowerCase());
                isCorrect = alternatives.includes(normalizedAnswer);
            }
            
            this.isFillCorrect = isCorrect;
            this.fillScoringDetail = null;
        } else {
            this.currentFillAnswer = '';
            setTimeout(() => {
                const input = document.getElementById('chinese-fill-input');
                if (input && !input.disabled) {
                    input.focus();
                }
            }, 150);
        }
    }
};
