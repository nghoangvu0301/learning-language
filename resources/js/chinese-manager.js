// chinese-manager.js
// ─────────────────────────────────────────────
// ALPINE COMPONENT CHO TOÀN BỘ TỪ VỰNG TIẾNG TRUNG
// ─────────────────────────────────────────────

function chineseVocabManager() {
    const getInitialStepFromHash = () => {
        const hash = window.location.hash.slice(1);
        if (hash.startsWith('exercise/')) return 'exercise-run';
        if (hash.startsWith('detail/')) return 'exercise-detail';
        if (hash.startsWith('exercise-history/')) return 'exercise-history';
        if (hash.startsWith('list/')) return 'list';
        if (hash === 'listening') return 'listening';
        return 'options';
    };

    return {
        ...window.chineseState,
        ...window.chineseHelpers,
        ...window.chineseSpeech,
        ...window.chineseCrud,
        ...window.chineseAi,
        ...window.chineseExercise,
        ...window.chineseListening,
        ...window.chineseStateManager,

        // ─────────────────────────────────────────────
        // VÒNG ĐỜI COMPONENT
        // ─────────────────────────────────────────────
        currentStep: getInitialStepFromHash(),

        get currentQuestion() {
            return this.exerciseQuestions?.[this.currentQuestionIndex] || null;
        },

        async init() {
            // Lắng nghe sự kiện từ sidebar
            window.addEventListener('show-add-modal', () => {
                this.showAddModal = true;
                this.newVocab = { word: '', pinyin: '', meaning: '', example: '', note: '', difficulty: 'easy' };
            });
            
            window.addEventListener('show-ai-modal', () => {
                this.showAiModal = true;
            });

            window.addEventListener('start-chinese-fill-exercise', () => {
                this.openChineseExerciseOptions('fill');
            });

            window.addEventListener('start-chinese-mcq-exercise', () => {
                this.openChineseExerciseOptions('mcq');
            });

            this.$watch('currentStep', (val) => {
                const isExercise = val === 'exercise-run';
                if (window.Alpine && window.Alpine.store('app')) {
                    window.Alpine.store('app').lockScroll = isExercise;
                }
                if (val === 'listening') {
                    if (!this.listeningTabs || this.listeningTabs.length === 0) {
                        this.openListeningModal();
                    }
                }
                if (val === 'exercise-options') {
                    this.loadAvailableVoices();
                    if (window.speechSynthesis) {
                        window.speechSynthesis.onvoiceschanged = () => {
                            this.loadAvailableVoices();
                        };
                    }
                }
                if (typeof this.saveNavigationToHash === 'function') {
                    this.saveNavigationToHash();
                }
            });

            this.$watch('exerciseSessionType', (val) => {
                if (val === 'hanzi_meaning') {
                    this.useAiScoring = false;
                }
            });

            this.$nextTick(() => {
                const isExercise = this.currentStep === 'exercise-run';
                if (window.Alpine && window.Alpine.store('app')) {
                    window.Alpine.store('app').lockScroll = isExercise;
                }
                if (this.currentStep === 'listening' && (!this.listeningTabs || this.listeningTabs.length === 0)) {
                    this.openListeningModal();
                }
            });

            if (typeof this.restoreNavigationFromHash === 'function') {
                await this.restoreNavigationFromHash();
            }

            if (!window.location.hash) {
                this.currentStep = 'options';
            }

            window.addEventListener('hashchange', async () => {
                if (typeof this.restoreNavigationFromHash === 'function') {
                    await this.restoreNavigationFromHash();
                }
            });

            if (window.speechSynthesis) {
                const utterance = new SpeechSynthesisUtterance('');
                utterance.volume = 0;
                window.speechSynthesis.speak(utterance);
            }

            if (typeof this.checkPendingExercise === 'function') {
                this.checkPendingExercise();
            }
        }
    };
}

window.chineseVocabManager = chineseVocabManager;