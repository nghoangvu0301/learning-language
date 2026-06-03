// modules/vocab-state.js
// ─────────────────────────────────────────────
// TRẠNG THÁI TIẾNG ANH
// ─────────────────────────────────────────────

window.vocabState = {
    currentStep: 'options',
    isRestoring: false,

    // --- Vocab list ---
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

    // --- Add modal ---
    showAddModal: false,
    rows: [{ word: '', type: 'noun', meaning: '', definition: '', example: '' }],

    // --- Exercise ---
    exerciseSessionType: 'mcq', // default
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

    // MCQ intermediate states
    mcqAnswered: false,
    mcqSelectedOption: null,
    mcqCorrectAnswer: null,
    selectedOptionId: null,

    // FILL intermediate states
    fillAnswered: false,
    currentFillAnswer: '',
    isFillCorrect: false,
    fillScoringDetail: null,

    // Pending exercises cache
    hasPendingExercise: false,
    pendingExerciseInfo: null,

    // --- AI modal ---
    showAiModal:        false,
    aiTab:              'image',
    aiImagePreview:     null,
    aiImageBase64:      null,
    aiImageMime:        'image/jpeg',
    aiTextInput:        '',
    aiExtraInstruction: '',
    aiLoading:          false,
    aiSaving:           false,
    aiResults:          [],
    aiError:            null,

    // --- Dialogs ---
    toast:         { show: false, type: 'success', title: '', message: '', duplicates: [], timeout: null },
    confirmDialog: { show: false, title: '', message: '', onConfirm: null },
    loadingDialog: { show: false, title: '', message: '' },

    // --- History ---
    historyList: [],
    historyLoading: false,
    historyDetailSession: null,
    historyDetailItems: [],
    showVersionsModal: false,
    versionsList: [],
    loadingDetailSessionId: null,

    // --- Exercise Configuration ---
    exerciseFormat: 'mcq',
    useAiScoring: false,
    direction: 1,
    letter: 'all',

    // --- Speech (Phát âm) ---
    speechEnabled:         true,
    speechPlaying:         false,
    speechSentences:       [],
    speechUtterance:       null,
    speechRate:            0.85,
    speechVoice:           null,
    speechAvailableVoices: [],

    // --- Listening (Luyện nghe & đọc) ---
    listeningTabs:           [],
    activeTabId:             null,
    listeningStep:           'editor',
    listeningContent:        '',
    listeningTitle:          '',
    listeningVocabularies:   [],
    listeningLessons:        [],
    listeningLessonsLoading: false,
    listeningCurrentLesson:  null,
    listeningLoading:        false,
    listeningSaving:         false,
    currentEditingLessonId:  null,
    listeningTopics:         [],
    selectedTopicId:         '',
    newTopicName:            '',
    selectedLibraryTopicId:  'all',

    // --- Listening Dialogs ---
    showWordDialog:   false,
    currentWord:      '',
    currentStartPos:  0,
    currentEndPos:    0,
    currentWordId:    null,
    wordMeaning:      '',
    showEditDialog:   false,
    editWordId:       null,
    editWordText:     '',
    editWordMeaning:  '',

    // --- Dictionary (Tra từ) ---
    showDictionaryModal: false,
    dictionaryLoading: false,
    dictionaryError: null,
    dictionaryData: null,
};
