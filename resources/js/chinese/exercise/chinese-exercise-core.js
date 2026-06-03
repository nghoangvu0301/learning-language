// modules/chinese-exercise/chinese-exercise-core.js
// ─────────────────────────────────────────────
// CORE EXERCISE - CHINESE (CLIENT-FIRST)
// ─────────────────────────────────────────────

window.chineseExerciseCore = {
    userAnswers: {},
    exerciseToken: null,
    exerciseTempId: null,
    exerciseStartedAt: null,
    exerciseFormat: 'mcq',
    useAiScoring: false,
    fillAnswered: false,
    currentFillAnswer: '',
    isFillCorrect: false,
    fillScoringDetail: null,

    openChineseExerciseOptions(format) {
        this.exerciseFormat = format || 'mcq';
        this.currentStep = 'exercise-options';
        this.exerciseRedoSessionId = null; // Reset bài redo cũ
        this.useAiScoring = false;
        if (typeof this.checkPendingExercise === 'function') this.checkPendingExercise();
    },

    closeExercise() {
        if (typeof this.stopContinuousReading === 'function') {
            this.stopContinuousReading();
        }
        this.currentStep = 'options';
        this.exerciseSessionId = null;
        this.exerciseTempId = null;
        this.exerciseToken = null;
        this.exerciseRedoSessionId = null; // 👈 THÊM
        this.exerciseQuestions = [];
        this.currentQuestionIndex = 0;
        this.exerciseResult = null;
        this.selectedAnswer = null;
        this.userAnswers = {};
        this.mcqAnswered = false;
        this.mcqSelectedOption = null;
        this.mcqCorrectAnswer = null;
        
        if (typeof this._resetFillUI === 'function') this._resetFillUI();

        if (this.mcqKeyboardHandler) {
            document.removeEventListener('keydown', this.mcqKeyboardHandler);
            this.mcqKeyboardHandler = null;
        }
        if (typeof this.saveState === 'function') this.saveState();
    },

    async startExercise(sessionType) {
        if (typeof this.stopContinuousReading === 'function') {
            this.stopContinuousReading();
        }
        this.exerciseSessionType = sessionType;
        this.exerciseIsLoading = true;
        this.userAnswers = {};

        try {
            const body = { 
                session_type: sessionType, 
                count: this.questionCount || 20,
                scoring_mode: this.exerciseFormat || 'mcq',
                use_ai_scoring: this.useAiScoring
            };
            if (this.exerciseRedoSessionId) {
                body.redo_session_id = this.exerciseRedoSessionId;
            }
            const res = await fetch('/api/chinese/exercises/generate', {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(body)
            });

            const data = await res.json();

            if (res.ok) {
                // Client-first temporary ID
                this.exerciseTempId = 'tmp_' + Date.now();
                this.exerciseToken = data.token;
                this.exerciseSessionId = this.exerciseTempId;

                this.exerciseQuestions = data.questions || [];
                this.exerciseTotalWords = data.total_words;
                this.exerciseRemainingWords = data.remaining_words;

                this.currentQuestionIndex = 0;
                this.selectedAnswer = null;
                this.exerciseStartedAt = Date.now();
                this.exerciseRedoSessionId = null; // Reset bài redo cũ

                // Setup MCQ dynamic UI
                this.mcqAnswered = false;
                this.mcqSelectedOption = null;
                this.mcqCorrectAnswer = null;
                this.selectedOptionId = null;

                if (typeof this._resetFillUI === 'function') this._resetFillUI();

                this.initMcqKeyboardListener();
                this.currentStep = 'exercise-run';

                // Save snapshot + state to LocalStorage
                this._saveSnapshot();
                this._saveState();
                if (typeof this.saveState === 'function') this.saveState();

                if (data.remaining_words > 0) {
                    this.showToast('info', '📊 Tiến độ', `Còn ${data.remaining_words} từ chưa học trong kho`, 2500);
                }
                this.showToast('success', 'Bắt đầu!', `Bài tập có ${this.exerciseQuestions.length} câu`, 1000);
                setTimeout(() => {
                    this.autoSpeakCurrentQuestion();
                    if (this.exerciseFormat === 'fill') {
                        const input = document.getElementById('chinese-fill-input');
                        if (input && !input.disabled) {
                            input.focus();
                        }
                    }
                }, 500);
            } else {
                throw new Error(data.message || 'Lỗi không xác định khi tạo bài tập');
            }
        } catch (e) {
            this.showToast('error', 'Lỗi', e.message);
            this.currentStep = 'options';
        } finally {
            this.exerciseIsLoading = false;
        }
    },

    async submitAllAnswers() {
        if (this.exerciseIsSubmitting) return;

        // Dừng đọc liên tục và phát âm hoàn toàn
        if (this.continuousReading) {
            this.continuousReading = false;
        }
        if (typeof this.stopContinuousReading === 'function') {
            this.stopContinuousReading();
        }
        if (window.speechSynthesis.speaking) {
            window.speechSynthesis.cancel();
        }

        if (!this.exerciseToken) {
            this.showToast('error', 'Lỗi!', 'Token bài tập không hợp lệ. Vui lòng bắt đầu lại.', 4000);
            return;
        }

        if (!this.userAnswers || Object.keys(this.userAnswers).length === 0) {
            this.showToast('warning', 'Chưa có câu trả lời', 'Hãy làm ít nhất 1 câu trước khi nộp', 2000);
            return;
        }

        this.exerciseIsSubmitting = true;
        this.showLoading('Đang nộp bài...', 'Vui lòng chờ trong giây lát');

        try {
            const res = await fetch('/api/chinese/exercises/submit', {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    token: this.exerciseToken,
                    answers: this.userAnswers
                })
            });

            const data = await res.json();
            this.hideLoading();
            this.exerciseIsSubmitting = false;

            if (res.ok) {
                // Clear pending localStorage cache
                this._clearCache(this.exerciseTempId);
                this.hasPendingExercise = false;
                this.pendingExerciseInfo = null;

                this.exerciseResult = data;
                this.currentStep = 'exercise-finished';
                if (typeof this.saveState === 'function') this.saveState();

                this.showToast('success', '🎉 Nộp bài thành công!',
                    `Điểm: ${data.score_points}/${data.total_questions} (${data.percentage || 0}%)`, 4000);
            } else {
                throw new Error(data.message || 'Không thể nộp bài');
            }
        } catch (e) {
            this.hideLoading();
            this.exerciseIsSubmitting = false;
            this.showToast('error', 'Lỗi nộp bài', e.message, 5000);
        }
    },

    async submitEarlyFinish() {
        const answeredCount = Object.keys(this.userAnswers).length;
        const totalCount = this.exerciseQuestions.length;
        if (answeredCount === 0) {
            this.showToast('warning', 'Chưa làm câu nào', 'Hãy trả lời ít nhất 1 câu trước khi nộp', 2000);
            return;
        }

        const confirmed = await this.showConfirmModal(
            'Nộp bài sớm',
            `Bạn đã làm ${answeredCount}/${totalCount} câu. Các câu chưa làm sẽ bị tính là trả lời sai. Bạn có chắc chắn muốn nộp bài sớm không?`,
            '⚠️',
            'Nộp bài'
        );
        if (confirmed) await this.submitAllAnswers();
    },

    // ── LocalStorage Helpers ──────────────────────────────────────────────────

    _saveSnapshot() {
        if (!this.exerciseTempId) return;
        localStorage.setItem(`exercise_snapshot_${this.exerciseTempId}`, JSON.stringify({
            tempId: this.exerciseTempId,
            token: this.exerciseToken,
            questions: this.exerciseQuestions,
            sessionType: this.exerciseSessionType,
            exerciseFormat: this.exerciseFormat,
            useAiScoring: this.useAiScoring,
            totalWords: this.exerciseTotalWords,
            remainingWords: this.exerciseRemainingWords,
            createdAt: new Date().toISOString(),
        }));
    },

    _saveState() {
        if (!this.exerciseTempId) return;
        localStorage.setItem(`exercise_state_${this.exerciseTempId}`, JSON.stringify({
            tempId: this.exerciseTempId,
            currentIndex: this.currentQuestionIndex,
            userAnswers: this.userAnswers,
            mcqAnswered: this.mcqAnswered,
            mcqSelectedOption: this.mcqSelectedOption,
            mcqCorrectAnswer: this.mcqCorrectAnswer,
            selectedAnswer: this.selectedAnswer,
            fillAnswered: this.fillAnswered,
            currentFillAnswer: this.currentFillAnswer,
            isFillCorrect: this.isFillCorrect,
            savedAt: new Date().toISOString(),
        }));
    },

    saveExerciseCache() { this._saveState(); },
    saveCompleteState() { this._saveState(); },

    _clearCache(tempId) {
        if (!tempId) return;
        localStorage.removeItem(`exercise_snapshot_${tempId}`);
        localStorage.removeItem(`exercise_state_${tempId}`);
    },
};
