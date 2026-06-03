/**
 * vocab-manager.js - Alpine component quản lý từ vựng Tiếng Anh
 * 
 * Kiến trúc:
 * - State từ Alpine.store('english') (nguồn dữ liệu duy nhất)
 * - Window objects vẫn sync qua store để tương thích
 */

function vocabManager() {
    const store = window.Alpine?.store('english') || {};

    const getInitialStepFromHash = () => {
        const hash = window.location.hash.slice(1);
        if (hash.startsWith('exercise/')) return 'exercise-run';
        if (hash.startsWith('writing/')) return 'writing-run';
        if (hash === 'writing-result') return 'writing-result';
        if (hash.startsWith('detail/')) return 'exercise-detail';
        if (hash.startsWith('exercise-history/')) return 'exercise-history';
        if (hash === 'writing-options') return 'writing-options';
        if (hash.startsWith('list/')) return 'list';
        if (hash === 'listening') return 'listening';
        return 'options';
    };

    return {
        // Spread window objects for backward compatibility with existing modules
        ...window.vocabState,
        ...window.vocabHelpers,
        ...window.vocabSpeech,
        ...window.vocabCrud,
        ...window.vocabAi,
        ...window.vocabExercise,
        ...window.vocabListening,
        ...window.vocabStateManager,
        ...window.vocabDictionary,
        ...window.exerciseHistory,
        ...(window.vocabWriting || {}),

        // ─────────────────────────────────────────────
        // VÒNG ĐỜI COMPONENT
        // ─────────────────────────────────────────────
        currentStep: getInitialStepFromHash(),

        get currentQuestion() {
            return this.exerciseQuestions?.[this.currentQuestionIndex] || null;
        },

        async init() {
            // Đồng bộ store → Alpine.store('english') để truy cập giữa các component
            const syncStore = () => {
                try {
                    const eng = window.Alpine.store('english');
                    if (eng) {
                        Object.assign(eng, {
                            currentStep: this.currentStep,
                            writingType: this.writingType,
                            writingLessons: this.writingLessons,
                            writingTopics: this.writingTopics,
                            writingLoading: this.writingLoading,
                            writingSaving: this.writingSaving,
                            writingTotalBlank: this.writingTotalBlank,
                            writingSegments: this.writingSegments,
                            writingCurrentSegment: this.writingCurrentSegment,
                            writingBlanks: this.writingBlanks,
                            writingFilledBlanks: this.writingFilledBlanks,
                            writingCorrectBlanks: this.writingCorrectBlanks,
                            writingWrongBlanks: this.writingWrongBlanks,
                            writingRemainingBlanks: this.writingRemainingBlanks,
                        });
                    }
                } catch (e) { /* store chưa sẵn sàng */ }
            };

            // Lắng nghe sự kiện từ sidebar
            window.addEventListener('show-add-modal', () => {
                this.showAddModal = true;
                this.newVocab = { word: '', type: 'noun', meaning: '', definition: '', example: '' };
            });
            
            window.addEventListener('show-ai-modal', () => {
                this.showAiModal = true;
            });

            window.addEventListener('start-english-fill-exercise', () => {
                this.openExerciseOptions('fill');
            });
            window.addEventListener('start-fill-exercise', () => {
                this.openExerciseOptions('fill');
            });
            window.addEventListener('start-english-mcq-exercise', () => {
                this.openExerciseOptions('mcq');
            });
            window.addEventListener('start-mcq-exercise', () => {
                this.openExerciseOptions('mcq');
            });

            this.$watch('currentStep', async (val) => {
                syncStore();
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
                if (val === 'writing-options') {
                    if (typeof this.loadWritingTopics === 'function') {
                        await this.loadWritingTopics();
                    }
                    this.writingSelectedTopicId = null;
                    this.writingLessons = [];
                }
                if (typeof this.saveNavigationToHash === 'function') {
                    this.saveNavigationToHash();
                }
            });

            this.$nextTick(() => {
                syncStore();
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

window.vocabManager = vocabManager;