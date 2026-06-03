/**
 * core/base-state-manager.js
 * Quản lý trạng thái cơ sở - dùng chung cho English và Chinese.
 * Quản lý hash URL navigation, khôi phục trạng thái từ localStorage.
 * 
 * Cách dùng: merge vào window.vocabStateManager / window.chineseStateManager
 * Subclass override languageCheck để phân biệt English/Chinese khi restore.
 */
const baseStateManager = {
    isUpdatingHash: false,

    // Config hooks (subclass override)
    /** Tiền tố step cho exercise */
    exerciseStepPrefix: 'exercise',
    
    /** Các step hợp lệ (không có tham số) */
    validSteps: ['options', 'exercise-options', 'listening', 'exercise-finished'],

    /** Kiểm tra xem snapshot có thuộc ngôn ngữ này không */
    languageCheck(snapshot) {
        return true; // mặc định cho phép, subclass override để phân biệt
    },

    // Core methods

    saveNavigationToHash() {
        if (this.isUpdatingHash) return;
        this.isUpdatingHash = true;

        let hash = '';
        switch (this.currentStep) {
            case 'options':
            case 'exercise-finished':
            case 'listening':
                hash = this.currentStep;
                break;
            case 'list':
                hash = `list/${this.vocabFilter || 'all'}/${this.vocabPagination?.current_page || 1}`;
                break;
            case 'exercise-history':
                hash = 'exercise-history';
                break;
            case 'exercise-detail':
                if (this.historyDetailSession?.id) hash = `detail/${this.historyDetailSession.id}`;
                break;
            case 'exercise-run':
            case 'exercise-mcq-run':
                if (this.exerciseTempId) hash = `exercise/${this.exerciseTempId}`;
                break;
        }

        if (hash && window.location.hash !== `#${hash}`) {
            window.location.hash = hash;
        }

        setTimeout(() => { this.isUpdatingHash = false; }, 100);
    },

    getNavigationFromHash() {
        const hash = window.location.hash.slice(1);
        if (!hash) return { step: 'options' };

        if (hash.startsWith('exercise/')) {
            return { step: 'exercise', tempId: hash.split('/')[1] };
        }
        if (hash.startsWith('detail/')) {
            return { step: 'detail', session_id: parseInt(hash.split('/')[1]) };
        }
        if (hash === 'exercise-history') return { step: 'exercise-history' };
        if (hash.startsWith('list/')) {
            const parts = hash.split('/');
            return { step: 'list', vocab_filter: parts[1] || 'all', vocab_page: parseInt(parts[2]) || 1 };
        }

        if (this.validSteps.includes(hash)) return { step: hash };
        return { step: 'options' };
    },

    async restoreNavigationFromHash() {
        if (this.isUpdatingHash) return;
        const nav = this.getNavigationFromHash();

        try {
            switch (nav.step) {
                case 'exercise':
                    await this._restoreExerciseFromHash(nav.tempId);
                    break;
                case 'detail':
                    this.currentStep = 'exercise-detail';
                    if (typeof this.viewDetail === 'function') {
                        await this.viewDetail(nav.session_id);
                    }
                    break;
                case 'exercise-history':
                    this.currentStep = 'exercise-history';
                    if (typeof this.loadHistory === 'function') await this.loadHistory();
                    break;
                case 'list':
                    if (nav.vocab_filter) this.vocabFilter = nav.vocab_filter;
                    this.currentStep = 'list';
                    if (typeof this.loadList === 'function') await this.loadList(nav.vocab_page || 1);
                    break;
                default:
                    if (this.currentStep !== (nav.step || 'options')) {
                        this.currentStep = nav.step || 'options';
                    }
            }
        } catch (error) {
            console.error('Khôi phục điều hướng thất bại:', error);
            this.currentStep = 'options';
        }
    },

    async _restoreExerciseFromHash(tempId) {
        if (!tempId || !tempId.startsWith('tmp_')) {
            this.currentStep = 'options';
            this.clearHash();
            return;
        }

        const snapRaw = localStorage.getItem(`exercise_snapshot_${tempId}`);
        const stateRaw = localStorage.getItem(`exercise_state_${tempId}`);

        if (!snapRaw || !stateRaw) {
            console.log('Không có dữ liệu localStorage cho tempId:', tempId);
            this.currentStep = 'options';
            this.clearHash();
            return;
        }

        try {
            const snapshot = JSON.parse(snapRaw);

            if (!this.languageCheck(snapshot)) {
                console.log('Hash thuộc module ngôn ngữ khác. Bỏ qua.');
                this.currentStep = 'options';
                this.clearHash();
                return;
            }

            const hoursDiff = (Date.now() - new Date(snapshot.createdAt)) / 3600000;
            if (hoursDiff >= 24) {
                localStorage.removeItem(`exercise_snapshot_${tempId}`);
                localStorage.removeItem(`exercise_state_${tempId}`);
                this.currentStep = 'options';
                this.clearHash();
                return;
            }

            const state = JSON.parse(stateRaw);
            this.pendingExerciseInfo = {
                tempId: tempId,
                sessionType: snapshot.sessionType,
                answersCount: Object.keys(state.userAnswers || {}).length,
                totalQuestions: snapshot.questions?.length || 20,
                savedAt: state.savedAt,
            };
            this.hasPendingExercise = true;

            if (typeof this.resumeExercise === 'function') {
                await this.resumeExercise();
            }
        } catch (e) {
            console.error('_restoreExerciseFromHash error:', e);
            this.currentStep = 'options';
            this.clearHash();
        }
    },

    clearHash() {
        if (window.location.hash) {
            history.replaceState(null, '', window.location.pathname + window.location.search);
        }
    },

    saveState() { this.saveNavigationToHash(); },
};

export default baseStateManager;