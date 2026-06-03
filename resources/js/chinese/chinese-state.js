// modules/chinese-state.js
// ─────────────────────────────────────────────
// TRẠNG THÁI TIẾNG TRUNG
// ─────────────────────────────────────────────

window.chineseState = {
    currentStep: 'options',
    isRestoring: false,

    // --- Danh sách từ vựng ---
    vocabList: [],
    vocabPagination: null,
    vocabFilter: 'all',
    vocabPerPage: 20,
    vocabSortBy: 'word',
    vocabSortOrder: 'asc',
    vocabLoading: false,
    selectedIds: [],
    editingId: null,
    editForm: { word: '', pinyin: '', type: 'noun', meaning: '', tone: null, radical_id: null },
    vocabSaving: false,
    vocabUpdating: false,

    // --- Modal thêm ---
    showAddModal: false,
    rows: [{ word: '', pinyin: '', type: 'noun', meaning: '', tone: null, radical_id: null }],

    // --- Bài tập ---
    exerciseSessionType: 'hanzi_meaning',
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
    currentFillKeyboardKeys: [],

    // Trạng thái MCQ
    mcqAnswered: false,
    mcqSelectedOption: null,
    mcqCorrectAnswer: null,
    selectedOptionId: null,

    // Cache bài tập đang dở
    hasPendingExercise: false,
    pendingExerciseInfo: null,

    // --- Modal AI ---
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

    // --- Hộp thoại ---
    toast:         { show: false, type: 'success', title: '', message: '', duplicates: [], timeout: null },
    confirmDialog: { show: false, title: '', message: '', onConfirm: null },
    loadingDialog: { show: false, title: '', message: '' },

    // --- Lịch sử ---
    historyList: [],
    historyLoading: false,
    historyDetailSession: null,
    historyDetailItems: [],
    showVersionsModal: false,
    versionsList: [],
    loadingDetailSessionId: null,

    // --- Cấu hình bài tập ---
    exerciseFormat: 'mcq',

    // --- Phát âm ---
    speechEnabled:         true,
    speechPlaying:         false,
    speechSentences:       [],
    speechUtterance:       null,
    speechRate:            0.85,
    speechVoice:           null,
    speechAvailableVoices: [],

    // --- Luyện nghe ---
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

    // --- Hộp thoại nghe ---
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
};