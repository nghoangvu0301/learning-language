// modules/chinese-exercise/chinese-exercise-pending.js
// ─────────────────────────────────────────────
// PENDING EXERCISE - CHINESE (CLIENT-FIRST)
// ─────────────────────────────────────────────

window.chineseExercisePending = {
    hasPendingExercise: false,
    pendingExerciseInfo: null,

    checkPendingExercise() {
        const pending = [];
        const chineseTypes = ['hanzi_meaning', 'meaning_hanzi', 'pinyin_hanzi', 'hanzi_pinyin', 'tone', 'radical'];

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

                // Kiểm tra loại bài tập để lọc Tiếng Trung
                if (!chineseTypes.includes(snapshot.sessionType)) continue;

                // CHỈ lọc bài tập có cùng định dạng (MCQ vs FILL)
                const snapshotFormat = snapshot.exerciseFormat || 'mcq';
                if (snapshotFormat !== this.exerciseFormat) continue;

                // Kiểm tra hết hạn 24h
                const hoursDiff = (Date.now() - new Date(snapshot.createdAt)) / 3600000;
                if (hoursDiff >= 24) {
                    this._clearCache(tempId);
                    continue;
                }

                const answersCount = Object.keys(state.userAnswers || {}).length;
                if (answersCount === 0) continue; // Chưa làm câu nào thì không coi là đang dở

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

        // Sort by saved time, descending
        const latest = pending.sort((a, b) => new Date(b.savedAt) - new Date(a.savedAt))[0];
        this.hasPendingExercise = true;
        this.pendingExerciseInfo = latest;
        return latest;
    },

    async handleStartOrResume(sessionType) {
        // Kiểm tra xem có bài tập nào đang dở của Tiếng Trung không
        this.checkPendingExercise();

        if (this.hasPendingExercise && this.pendingExerciseInfo) {
            const info = this.pendingExerciseInfo;
            const typeLabels = {
                'hanzi_meaning': 'Hán tự -> Nghĩa',
                'meaning_hanzi': 'Nghĩa -> Hán tự',
                'pinyin_hanzi': 'Pinyin -> Hán tự',
                'hanzi_pinyin': 'Hán tự -> Pinyin',
                'tone': 'Thanh điệu',
                'radical': 'Bộ thủ'
            };

            const confirmResume = await this.showConfirmModal(
                'Bài tập chưa hoàn thành',
                `📀 Bạn có bài tập tiếng Trung đang làm dở!\n\n` +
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
        // Bấm "Bắt đầu mới" sẽ xóa trạng thái dở dang và giải phóng giao diện chọn option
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

            // Khôi phục dữ liệu
            this.exerciseTempId = tempId;
            this.exerciseSessionId = tempId;
            this.exerciseToken = snapshot.token;
            this.exerciseQuestions = snapshot.questions || [];
            this.exerciseSessionType = snapshot.sessionType;
            this.exerciseFormat = snapshot.exerciseFormat || 'mcq';
            this.useAiScoring = snapshot.useAiScoring !== undefined ? snapshot.useAiScoring : true;
            this.exerciseTotalWords = snapshot.totalWords || 0;
            this.exerciseRemainingWords = snapshot.remainingWords || 0;

            // Khôi phục tiến độ làm bài
            this.currentQuestionIndex = state.currentIndex || 0;
            this.userAnswers = state.userAnswers || {};
            
            // Khôi phục MCQ
            this.mcqAnswered = state.mcqAnswered || false;
            this.mcqSelectedOption = state.mcqSelectedOption || null;
            this.mcqCorrectAnswer = state.mcqCorrectAnswer || null;
            this.selectedAnswer = state.selectedAnswer || null;

            // Khôi phục FILL
            this.fillAnswered = state.fillAnswered || false;
            this.currentFillAnswer = state.currentFillAnswer || '';
            this.isFillCorrect = state.isFillCorrect || false;

            this.initMcqKeyboardListener();
            this.currentStep = 'exercise-run';

            if (this.exerciseFormat === 'fill') {
                if (typeof this._initFillKeyboard === 'function') {
                    this._initFillKeyboard();
                }
            }

            if (typeof this.saveState === 'function') this.saveState();

            this.showToast('success', '📀 Đã khôi phục',
                `Tiếp tục câu ${this.currentQuestionIndex + 1}/${this.exerciseQuestions.length}`, 2000);

            setTimeout(() => {
                this.autoSpeakCurrentQuestion();
                if (this.exerciseFormat === 'fill' && !this.fillAnswered) {
                    const input = document.getElementById('chinese-fill-input');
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
