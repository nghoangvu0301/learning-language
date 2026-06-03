/**
 * english/vocab-state-manager.js
 * Quản lý hash URL cho English.
 * Sử dụng baseStateManager để tránh duplicate code.
 */
import baseStateManager from '../core/base-state-manager.js';

window.vocabStateManager = {
    ...baseStateManager,

    validSteps: [
        'options', 'exercise-options', 'writing-options', 'listening',
        'exercise-history', 'exercise-finished', 'writing-result',
    ],

    /** English chỉ nhận exercise không phải Chinese */
    languageCheck(snapshot) {
        const chineseTypes = ['hanzi_meaning', 'meaning_hanzi', 'pinyin_hanzi', 'hanzi_pinyin', 'tone', 'radical'];
        if ((snapshot.language && snapshot.language !== 'english') ||
            (!snapshot.language && chineseTypes.includes(snapshot.sessionType))) {
            return false;
        }
        return true;
    },

    saveNavigationToHash() {
        if (this.isUpdatingHash) return;
        this.isUpdatingHash = true;

        let hash = '';
        switch (this.currentStep) {
            case 'options':
            case 'exercise-options':
            case 'writing-options':
            case 'listening':
            case 'exercise-history':
            case 'exercise-finished':
            case 'writing-result':
                hash = this.currentStep;
                break;
            case 'list':
                hash = `list/${this.vocabFilter || 'all'}/${this.vocabPagination?.current_page || 1}`;
                break;
            case 'exercise-detail':
                if (this.historyDetailSession?.id) hash = `detail/${this.historyDetailSession.id}`;
                break;
            case 'exercise-run':
            case 'exercise-mcq-run':
                if (this.exerciseTempId) hash = `exercise/${this.exerciseTempId}`;
                break;
            case 'writing-run':
                if (this.writingTempId) hash = `writing/${this.writingTempId}`;
                else hash = 'writing-options';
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
        if (hash.startsWith('writing/')) {
            return { step: 'writing', tempId: hash.split('/')[1] };
        }
        if (hash.startsWith('detail/')) {
            return { step: 'detail', session_id: parseInt(hash.split('/')[1]) };
        }
        if (hash === 'exercise-history') return { step: 'exercise-history' };
        if (hash === 'writing-options') return { step: 'writing-options' };
        if (hash === 'writing-result') return { step: 'writing-result' };
        if (hash.startsWith('list/')) {
            const parts = hash.split('/');
            return { step: 'list', vocab_filter: parts[1] || 'all', vocab_page: parseInt(parts[2]) || 1 };
        }

        const validSteps = ['options', 'exercise-options', 'writing-options', 'writing-result', 'listening', 'exercise-finished'];
        if (validSteps.includes(hash)) return { step: hash };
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
                    if (this.currentStep !== 'exercise-detail') this.currentStep = 'exercise-detail';
                    if (typeof this.viewDetail === 'function') await this.viewDetail(nav.session_id);
                    break;
                case 'exercise-history':
                    if (this.currentStep !== 'exercise-history') this.currentStep = 'exercise-history';
                    if (typeof this.loadHistory === 'function') await this.loadHistory();
                    break;
                case 'writing':
                    if (typeof this.restoreWritingFromHash === 'function') {
                        await this.restoreWritingFromHash(nav.tempId);
                    }
                    break;
                case 'writing-result':
                    if (this.currentStep !== 'writing-result') this.currentStep = 'writing-result';
                    break;
                case 'list':
                    if (nav.vocab_filter) this.vocabFilter = nav.vocab_filter;
                    if (nav.vocab_page) this.currentPage = nav.vocab_page;
                    if (this.currentStep !== 'list') this.currentStep = 'list';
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
};