// modules/chinese-exercise/chinese-exercise-mcq.js
// ─────────────────────────────────────────────
// MCQ EXERCISE - CHINESE (CLIENT-FIRST)
// ─────────────────────────────────────────────

window.chineseExerciseMcq = {
    selectAnswer(optionId) {
        if (this.mcqAnswered) return;

        const q = this.exerciseQuestions[this.currentQuestionIndex];
        if (!q) return;

        this.userAnswers[q.temp_key] = String(optionId);
        this.mcqSelectedOption = optionId;
        this.selectedAnswer = optionId;

        this._persistState();
    },

    confirmMcqAnswer() {
        if (this.mcqSelectedOption === null && this.mcqSelectedOption !== 0) {
            this.showToast('warning', 'Chưa chọn đáp án', 'Vui lòng chọn một đáp án!', 1000);
            return;
        }
        if (this.mcqAnswered) return;

        const q = this.exerciseQuestions[this.currentQuestionIndex];
        if (!q) return;

        // Ensure saved to userAnswers
        if (this.userAnswers[q.temp_key] === undefined) {
            this.userAnswers[q.temp_key] = String(this.mcqSelectedOption);
        }

        const correctOption = q.options.find(opt => opt.is_correct === true);
        this.mcqCorrectAnswer = correctOption ? correctOption.id : null;
        this.mcqAnswered = true;

        this._persistState();

        // Scroll correct answer into view if needed
        setTimeout(() => {
            const el = document.querySelector(`[data-option-id="${this.mcqCorrectAnswer}"]`);
            if (el) el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }, 100);
    },

    nextQuestion() {
        if (this.exerciseFormat === 'fill') {
            if (!this.fillAnswered) {
                this.confirmFillAnswer();
                return;
            }
        } else {
            if (!this.mcqAnswered) {
                this.confirmMcqAnswer();
                return;
            }
        }

        if (this.currentQuestionIndex + 1 < this.exerciseQuestions.length) {
            this.currentQuestionIndex++;
            this._resetMcqUI();
            if (typeof this._resetFillUI === 'function') this._resetFillUI();
            
            this._restoreCurrentQuestion();
            if (typeof this._restoreFillQuestion === 'function') this._restoreFillQuestion();
            
            this._persistState();
            if (typeof this.saveState === 'function') this.saveState();
            
            setTimeout(() => {
                this.autoSpeakCurrentQuestion();
                if (this.exerciseFormat === 'fill' && !this.fillAnswered) {
                    const input = document.getElementById('chinese-fill-input');
                    if (input && !input.disabled) {
                        input.focus();
                    }
                }
            }, 300);
        } else {
            this._showSubmitConfirmation();
        }
    },

    prevQuestion() {
        if (this.currentQuestionIndex <= 0) return;

        this.currentQuestionIndex--;
        this._resetMcqUI();
        if (typeof this._resetFillUI === 'function') this._resetFillUI();
        
        this._restoreCurrentQuestion();
        if (typeof this._restoreFillQuestion === 'function') this._restoreFillQuestion();
        
        this._persistState();
        if (typeof this.saveState === 'function') this.saveState();
        
        setTimeout(() => {
            if (this.exerciseFormat === 'fill' && !this.fillAnswered) {
                const input = document.getElementById('chinese-fill-input');
                if (input && !input.disabled) input.focus();
            }
        }, 150);
    },

    goToMcqQuestion(index) {
        if (index < 0 || index >= this.exerciseQuestions.length) return;
        this.currentQuestionIndex = index;
        this._resetMcqUI();
        if (typeof this._resetFillUI === 'function') this._resetFillUI();
        
        this._restoreCurrentQuestion();
        if (typeof this._restoreFillQuestion === 'function') this._restoreFillQuestion();
        
        this._persistState();
        if (typeof this.saveState === 'function') this.saveState();
        
        setTimeout(() => {
            if (this.exerciseFormat === 'fill' && !this.fillAnswered) {
                const input = document.getElementById('chinese-fill-input');
                if (input && !input.disabled) input.focus();
            }
        }, 150);
    },

    // ── Private helpers ───────────────────────────────────────────────────────

    _resetMcqUI() {
        this.mcqAnswered = false;
        this.mcqSelectedOption = null;
        this.mcqCorrectAnswer = null;
        this.selectedAnswer = null;
    },

    _restoreCurrentQuestion() {
        const q = this.exerciseQuestions[this.currentQuestionIndex];
        if (!q) return;

        const saved = this.userAnswers[q.temp_key];
        if (saved !== undefined) {
            this.mcqSelectedOption = parseInt(saved);
            this.selectedAnswer = parseInt(saved);
            const correctOption = q.options.find(opt => opt.is_correct === true);
            this.mcqCorrectAnswer = correctOption ? correctOption.id : null;
            this.mcqAnswered = true;
        }
    },

    _persistState() {
        if (typeof this._saveState === 'function') {
            this._saveState();
        } else if (typeof this.saveExerciseCache === 'function') {
            this.saveExerciseCache();
        }
    },

    async _showSubmitConfirmation() {
        const answeredCount = Object.keys(this.userAnswers).length;
        const totalCount = this.exerciseQuestions.length;

        if (answeredCount === 0) {
            this.showToast('warning', 'Chưa làm câu nào', 'Hãy trả lời ít nhất 1 câu', 2000);
            return;
        }

        const title = answeredCount < totalCount ? 'Nộp bài sớm' : '🎉 Hoàn thành bài tập!';
        const msg = answeredCount < totalCount
            ? `Bạn đã làm ${answeredCount}/${totalCount} câu. Các câu chưa làm sẽ bị tính là trả lời sai. Bạn có chắc muốn nộp bài không?`
            : `Chúc mừng bạn đã hoàn thành ${totalCount}/${totalCount} câu! Nhấp Xác nhận để nộp bài và xem kết quả.`;

        const confirmed = await this.showConfirmModal(title, msg, answeredCount < totalCount ? '⚠️' : '🎉', 'Nộp bài');
        if (confirmed) this.submitAllAnswers();
    },
};
