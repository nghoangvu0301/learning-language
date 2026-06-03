/**
 * english-store.js - Alpine Store cho English module
 * Thay thế window.vocabState + window.vocabHelpers + window.vocabSpeech + ...
 */

export default function (Alpine) {
    Alpine.store('english', {
        // ─── Điều hướng ──────────────────────────────────────────
        currentStep: 'options',
        isRestoring: false,

        // ─── Danh sách từ vựng ────────────────────────────────────
        vocabList: [],
        vocabPagination: null,
        vocabFilter: 'all',
        vocabPerPage: 20,
        vocabSortBy: 'word',
        vocabSortOrder: 'asc',
        vocabLoading: false,
        selectedIds: [],
        editingId: null,
        editForm: { word: '', type: 'noun', meaning: '', definition: '', example: '' },
        vocabSaving: false,
        vocabUpdating: false,

        // ─── Modal thêm ───────────────────────────────────────────
        showAddModal: false,
        rows: [{ word: '', type: 'noun', meaning: '', definition: '', example: '' }],

        // ─── Bài tập ────────────────────────────────────────────
        exerciseSessionType: 'mcq',
        exerciseToken: null,
        exerciseTempId: null,
        exerciseRedoSessionId: null,
        exerciseStartedAt: null,
        questionCount: 20,
        exerciseQuestions: [],
        currentQuestionIndex: 0,
        userAnswers: {},
        exerciseResult: null,
        exerciseRemainingWords: 0,
        exerciseTotalWords: 0,
        exerciseIsSubmitting: false,
        exerciseIsLoading: false,
        selectedAnswer: null,
        autoSpeak: true,
        continuousReading: false,
        showVirtualKeyboard: true,

        mcqAnswered: false,
        mcqSelectedOption: null,
        mcqCorrectAnswer: null,
        selectedOptionId: null,

        fillAnswered: false,
        currentFillAnswer: '',
        isFillCorrect: false,
        fillScoringDetail: null,

        hasPendingExercise: false,
        pendingExerciseInfo: null,

        // ─── Modal AI ────────────────────────────────────────────
        showAiModal: false,
        aiTab: 'image',
        aiImagePreview: null,
        aiImageBase64: null,
        aiImageMime: 'image/jpeg',
        aiTextInput: '',
        aiExtraInstruction: '',
        aiLoading: false,
        aiSaving: false,
        aiResults: [],
        aiError: null,

        // ─── Hộp thoại ─────────────────────────────────────────────
        toast: { show: false, type: 'success', title: '', message: '', duplicates: [], timeout: null },
        confirmDialog: { show: false, title: '', message: '', onConfirm: null },
        loadingDialog: { show: false, title: '', message: '' },

        // ─── Lịch sử ─────────────────────────────────────────────
        historyList: [],
        historyLoading: false,
        historyDetailSession: null,
        historyDetailItems: [],
        showVersionsModal: false,
        versionsList: [],
        loadingDetailSessionId: null,

        // ─── Cấu hình bài tập ────────────────────────────────────
        exerciseFormat: 'mcq',
        useAiScoring: false,
        direction: 1,
        letter: 'all',

        // ─── Phát âm ──────────────────────────────────────────────
        speechEnabled: true,
        speechPlaying: false,
        speechSentences: [],
        speechUtterance: null,
        speechRate: 0.85,
        speechVoice: null,
        speechAvailableVoices: [],

        // ─── Luyện nghe ───────────────────────────────────────────
        listeningTabs: [],
        activeTabId: null,
        listeningStep: 'editor',
        listeningContent: '',
        listeningTitle: '',
        listeningVocabularies: [],
        listeningLessons: [],
        listeningLessonsLoading: false,
        listeningCurrentLesson: null,
        listeningLoading: false,
        listeningSaving: false,
        currentEditingLessonId: null,
        listeningTopics: [],
        selectedTopicId: '',
        newTopicName: '',
        selectedLibraryTopicId: 'all',

        showWordDialog: false,
        currentWord: '',
        currentStartPos: 0,
        currentEndPos: 0,
        currentWordId: null,
        wordMeaning: '',
        showEditDialog: false,
        editWordId: null,
        editWordText: '',
        editWordMeaning: '',

        // ─── Từ điển ──────────────────────────────────────────
        showDictionaryModal: false,
        dictionaryLoading: false,
        dictionaryError: null,
        dictionaryData: null,

        // ─── Luyện viết ─────────────────────────────────────────────
        writingStep: 'options',
        writingType: 'listening',
        writingLessons: [],
        writingTopics: [],
        writingNewTopicName: '',
        writingSelectedLessonId: null,
        writingSelectedTopicId: null,
        writingFreeText: '',

        writingSessionId: null,
        writingTempId: null,
        writingSegments: [],
        writingCurrentSegment: 0,
        writingCurrentWords: [],
        writingBlanks: {},
        writingTotalBlank: 0,
        writingFilledBlanks: 0,
        writingCorrectBlanks: 0,
        writingWrongBlanks: 0,
        writingRemainingBlanks: 0,
        writingLoading: false,
        writingSaving: false,
        writingSpeechPlaying: false,

        writingScore: 0,
        writingCorrectBlank: 0,
        writingAnswers: [],
        writingShowDetail: false,

        writingHistory: [],
        writingFilterType: '',
        writingFilterTopicId: '',

        // ─── Phương thức luyện viết ───────────────────────────────
        writingGetBlankIndex(wordIndex) {
            const seg = this.writingSegments[this.writingCurrentSegment];
            if (!seg || !Array.isArray(seg.blanks)) return -1;
            const tokens = this._splitWritingWords(seg.text || '');
            let counter = -1;
            for (let i = 0; i <= wordIndex && i < tokens.length; i++) {
                if (tokens[i] === '___') counter++;
            }
            return counter;
        },

        writingGetBlankKey(wordIndex) {
            const idx = this.writingGetBlankIndex(wordIndex);
            return idx < 0 ? null : `${this.writingCurrentSegment}_${idx}`;
        },

        writingEnsureBlank(wordIndex) {
            const key = this.writingGetBlankKey(wordIndex);
            if (!key) return null;
            if (!this.writingBlanks[key]) {
                this.writingBlanks[key] = { userWord: '', color: 'wrong' };
            }
            return key;
        },

        goToWritingOptions() {
            if (typeof this.resetWritingState === 'function') this.resetWritingState();
            this.writingType = 'listening';
            this.currentStep = 'writing-options';
        },

        _splitWritingWords(text) {
            return String(text || '').split(/(\s+)/);
        },

        resetWritingState() {
            this.writingStep = 'options';
            this.writingType = 'listening';
            this.writingLessons = [];
            this.writingTopics = [];
            this.writingNewTopicName = '';
            this.writingSelectedLessonId = null;
            this.writingSelectedTopicId = null;
            this.writingFreeText = '';
            this.writingSessionId = null;
            this.writingTempId = null;
            this.writingSegments = [];
            this.writingCurrentSegment = 0;
            this.writingCurrentWords = [];
            this.writingBlanks = {};
            this.writingAnswers = [];
            this.writingScore = 0;
            this.writingTotalBlank = 0;
            this.writingCorrectBlank = 0;
            this.writingFilledBlanks = 0;
            this.writingCorrectBlanks = 0;
            this.writingWrongBlanks = 0;
            this.writingRemainingBlanks = 0;
            this.writingShowDetail = false;
            this.writingSpeechPlaying = false;
            this.writingHistory = [];
            this.writingFilterType = '';
            this.writingFilterTopicId = '';
            this.writingLoading = false;
            this.writingSaving = false;
        },
    });
}