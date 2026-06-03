// modules/chinese-exercise/chinese-exercise-navigation.js
// ─────────────────────────────────────────────
// KEYBOARD NAVIGATION - CHINESE (CLIENT-FIRST)
// ─────────────────────────────────────────────

window.chineseExerciseNavigation = {
    handleKeyboardNavigation(e) {
        if (this.currentStep !== 'exercise-run') return;

        if (this.exerciseFormat === 'fill') {
            if (this.fillAnswered && (e.key === 'Enter')) {
                e.preventDefault();
                this.nextQuestion();
            }
            return;
        }

        const q = this.exerciseQuestions[this.currentQuestionIndex];
        if (!q || !q.options) return;

        const options = q.options;
        const totalOpts = options.length;

        if (this.mcqAnswered) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                this.nextQuestion();
            }
            return;
        }

        switch (e.key) {
            case 'ArrowUp':
            case 'ArrowDown':
            case 'ArrowLeft':
            case 'ArrowRight':
                e.preventDefault();
                if (this.mcqSelectedOption === null) {
                    this.selectAnswer(options[0].id);
                } else {
                    const currentIdx = options.findIndex(opt => opt.id === this.mcqSelectedOption);
                    let targetIdx = currentIdx;

                    if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
                        // Toggle horizontally
                        if (currentIdx === 0) targetIdx = 1;
                        else if (currentIdx === 1) targetIdx = 0;
                        else if (currentIdx === 2) targetIdx = 3;
                        else if (currentIdx === 3) targetIdx = 2;
                    } else {
                        // Toggle vertically
                        if (currentIdx === 0) targetIdx = 2;
                        else if (currentIdx === 1) targetIdx = 3;
                        else if (currentIdx === 2) targetIdx = 0;
                        else if (currentIdx === 3) targetIdx = 1;
                    }

                    if (options[targetIdx]) {
                        this.selectAnswer(options[targetIdx].id);
                        setTimeout(() => {
                            const el = document.querySelector(`[data-option-id="${options[targetIdx].id}"]`);
                            if (el) el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                        }, 50);
                    }
                }
                break;

            case 'Enter':
            case ' ':
                if (this.mcqSelectedOption !== null) {
                    e.preventDefault();
                    this.confirmMcqAnswer();
                }
                break;

            case '1':
            case '2':
            case '3':
            case '4':
                const optIdx = parseInt(e.key) - 1;
                if (options[optIdx]) {
                    e.preventDefault();
                    this.selectAnswer(options[optIdx].id);
                    setTimeout(() => {
                        const el = document.querySelector(`[data-option-id="${options[optIdx].id}"]`);
                        if (el) el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }, 50);
                }
                break;
        }
    },

    initMcqKeyboardListener() {
        if (this.mcqKeyboardHandler) {
            document.removeEventListener('keydown', this.mcqKeyboardHandler);
        }
        this.mcqKeyboardHandler = this.handleKeyboardNavigation.bind(this);
        document.addEventListener('keydown', this.mcqKeyboardHandler);
    }
};
