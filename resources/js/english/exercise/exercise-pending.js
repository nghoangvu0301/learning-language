// modules/exercise/exercise-pending.js
// ─────────────────────────────────────────────
// PENDING EXERCISE - ENGLISH (CLIENT-FIRST)
// ─────────────────────────────────────────────

window.exercisePending = {
    hasPendingExercise: false,
    pendingExerciseInfo: null,

    checkPendingExercise() {
        const pending = [];
        const englishTypes = ['fill', 'mcq'];

        for (let i = 0; i < localStorage.length; i++) {
            const key = localStorage.key(i);
            if (!key || !key.startsWith('exercise_state_')) continue;

            try {
                const state = JSON.parse(localStorage.getItem(key));
                const tempId = state.tempId;
                if (!tempId) continue;

                const snapRaw = localStorage.getItem(`exercise_snapshot_${tempId}`);
                if (!snapRaw) continue;

                const snapshot = JSON.parse(snapRaw);

                if (!englishTypes.includes(snapshot.sessionType)) continue;

                const snapshotFormat = snapshot.exerciseFormat || 'mcq';
                if (snapshotFormat !== this.exerciseFormat) continue;

                const hoursDiff = (Date.now() - new Date(snapshot.createdAt)) / 3600000;
                if (hoursDiff >= 24) {
                    this._clearCache(tempId);
                    continue;
                }

                const answersCount = Object.keys(state.userAnswers || {}).length;
                if (answersCount === 0) continue;

                pending.push({
                    tempId: tempId,
                    sessionType: snapshot.sessionType,
                    exerciseFormat: snapshotFormat,
                    answersCount: answersCount,
                    totalQuestions: snapshot.questions?.length || 20,
                    savedAt: state.savedAt,
                    currentIndex: state.currentIndex || 0,
                });
            } catch (e) { /* ignore parse errors */ }
        }

        if (pending.length === 0) {
            this.hasPendingExercise = false;
            this.pendingExerciseInfo = null;
            return null;
        }

        const latest = pending.sort((a, b) => new Date(b.savedAt) - new Date(a.savedAt))[0];
        this.hasPendingExercise = true;
        this.pendingExerciseInfo = latest;
        return latest;
    },

    async handleStartOrResume(sessionType) {
        this.checkPendingExercise();

        if (this.hasPendingExercise && this.pendingExerciseInfo) {
            const info = this.pendingExerciseInfo;
            const typeLabels = {
                'fill': 'Điền từ',
                'mcq': 'Trắc nghiệm'
            };

            const confirmResume = await this.showConfirmModal(
                'Bài tập chưa hoàn thành',
                `📀 Bạn có bài tập tiếng Anh đang làm dở!\n\n` +
                `- Đã làm: ${info.answersCount}/${info.totalQuestions} câu\n` +
                `- Chế độ: ${typeLabels[info.sessionType] || info.sessionType}\n` +
                `- Lưu lúc: ${new Date(info.savedAt).toLocaleString()}\n\n` +
                `Bạn có muốn tiếp tục làm tiếp không?`,
                '📀',
                'Tiếp tục'
            );

            if (confirmResume) {
                await this.resumeExercise();
                return;
            } else {
                this._clearCache(info.tempId);
                this.hasPendingExercise = false;
                this.pendingExerciseInfo = null;
                this.exerciseRedoSessionId = null;
            }
        }
        await this.startExercise(sessionType);
    },

    resetAndStartNewExercise() {
        if (this.pendingExerciseInfo) {
            this._clearCache(this.pendingExerciseInfo.tempId);
        }
        this.hasPendingExercise = false;
        this.pendingExerciseInfo = null;
        this.exerciseRedoSessionId = null;
        this.showToast('info', 'Đã xóa bài làm dở', 'Bây giờ bạn có thể chọn các tùy chọn mới để bắt đầu.', 2000);
    },

    async resumeExercise() {
        if (!this.pendingExerciseInfo) return;

        const tempId = this.pendingExerciseInfo.tempId;
        const snapRaw = localStorage.getItem(`exercise_snapshot_${tempId}`);
        const stateRaw = localStorage.getItem(`exercise_state_${tempId}`);

        if (!snapRaw || !stateRaw) {
            this.showToast('error', 'Lỗi!', 'Không tìm thấy dữ liệu bài tập dở. Vui lòng bắt đầu mới.', 4000);
            this._clearCache(tempId);
            this.hasPendingExercise = false;
            this.pendingExerciseInfo = null;
            this.currentStep = 'options';
            return;
        }

        try {
            const snapshot = JSON.parse(snapRaw);
            const state = JSON.parse(stateRaw);

            this.exerciseTempId = tempId;
            this.exerciseSessionId = tempId;
            this.exerciseToken = snapshot.token;
            this.exerciseQuestions = snapshot.questions || [];
            this.exerciseSessionType = snapshot.sessionType;
            this.exerciseFormat = snapshot.exerciseFormat || 'mcq';
            this.useAiScoring = snapshot.useAiScoring !== undefined ? snapshot.useAiScoring : false;
            this.exerciseTotalWords = snapshot.totalWords || 0;
            this.exerciseRemainingWords = snapshot.remainingWords || 0;

            this.currentQuestionIndex = state.currentIndex || 0;
            this.userAnswers = state.userAnswers || {};
            
            this.mcqAnswered = state.mcqAnswered || false;
            this.mcqSelectedOption = state.mcqSelectedOption || null;
            this.mcqCorrectAnswer = state.mcqCorrectAnswer || null;
            this.selectedAnswer = state.selectedAnswer || null;

            this.fillAnswered = state.fillAnswered || false;
            this.currentFillAnswer = state.currentFillAnswer || '';
            this.isFillCorrect = state.isFillCorrect || false;

            this.initMcqKeyboardListener();
            this.currentStep = 'exercise-run';

            if (typeof this.saveState === 'function') this.saveState();

            this.showToast('success', '📀 Đã khôi phục',
                `Tiếp tục câu ${this.currentQuestionIndex + 1}/${this.exerciseQuestions.length}`, 2000);

            setTimeout(() => {
                this.autoSpeakCurrentQuestion();
                if (this.exerciseFormat === 'fill' && !this.fillAnswered) {
                    const input = document.getElementById('fill-answer-input');
                    if (input && !input.disabled) {
                        input.focus();
                    }
                }
            }, 500);

        } catch (e) {
            console.error('resumeExercise error:', e);
            this.showToast('error', 'Lỗi!', 'Không thể khôi phục phiên bài tập.', 3000);
            this._clearCache(tempId);
            this.hasPendingExercise = false;
            this.pendingExerciseInfo = null;
            this.currentStep = 'options';
        }
    },
};
