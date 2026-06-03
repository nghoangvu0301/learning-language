// modules/listening/listening-core.js
window.vocabListeningCore = {
    generateTabId() {
        return 'tab_' + Date.now() + '_' + Math.random().toString(36).substr(2, 8);
    },

    openListeningModal() {
        window._alpineData = this;
        
        const savedStateRaw = localStorage.getItem('vocab_listening_state');
        let restored = false;
        if (savedStateRaw) {
            try {
                const state = JSON.parse(savedStateRaw);
                if (state && Array.isArray(state.listeningTabs) && state.listeningTabs.length > 0) {
                    this.listeningTabs = state.listeningTabs;
                    this.activeTabId = state.activeTabId;
                    this.listeningStep = state.listeningStep || 'editor';
                    
                    const activeTab = this.listeningTabs.find(t => t.id === this.activeTabId) || this.listeningTabs[0];
                    this.activeTabId = activeTab.id;
                    this.listeningTitle = activeTab.title || '';
                    this.listeningContent = activeTab.content || '';
                    this.listeningVocabularies = [...(activeTab.vocabularies || [])];
                    this.currentEditingLessonId = activeTab.lessonId;
                    this.selectedTopicId = activeTab.topicId || '';
                    restored = true;

                    // Phục hồi nội dung vào DOM sau khi render
                    setTimeout(() => {
                        const container = document.getElementById('listening-text-content');
                        if (container && this.listeningStep === 'editor') {
                            container.innerHTML = '';
                            if (activeTab.content) {
                                if (activeTab.vocabularies && activeTab.vocabularies.length > 0 && typeof this.updateMarkedContent === 'function') {
                                    this.updateMarkedContent(activeTab.content);
                                } else {
                                    container.innerText = activeTab.content;
                                }
                            }
                        }
                    }, 50);
                }
            } catch (e) {
                console.error('Error restoring listening state:', e);
            }
        }
        
        if (!restored) {
            this.listeningTabs = [];
            this.activeTabId = null;
            this.listeningTitle = '';
            this.listeningContent = '';
            this.listeningVocabularies = [];
            this.currentEditingLessonId = null;
            this.listeningStep = 'editor';
            this.selectedTopicId = '';
            this.createNewTab();
        }

        this.showWordDialog = false;
        this.showEditDialog = false;

        if (typeof this.currentStep !== 'undefined') {
            this.currentStep = 'listening';
        }
        
        this.loadListeningLessons();
        if (typeof this.loadListeningTopics === 'function') {
            this.loadListeningTopics();
        }
        
        // Load danh sách giọng đọc
        this.loadAvailableVoices();
        
        // Web Speech API cần thời gian để load voices, lắng nghe sự kiện
        setTimeout(() => {
            this.preloadSpeechVoice();
        }, 500);
        
        if (window.speechSynthesis) {
            window.speechSynthesis.onvoiceschanged = () => {
                this.loadAvailableVoices();
                this.preloadSpeechVoice();
            };
        }
    },

    resetListeningState() {
        this.listeningTabs = [];
        this.activeTabId = null;
        this.listeningStep = 'editor';
        this.listeningLessons = [];
        this.listeningLoading = false;
        this.listeningTitle = '';
        this.listeningContent = '';
        this.listeningVocabularies = [];
        this.currentEditingLessonId = null;
        this.selectedTopicId = '';
        this.showWordDialog = false;
        this.currentWord = '';
        this.currentStartPos = 0;
        this.currentEndPos = 0;
        this.currentWordId = null;
        this.wordMeaning = '';
        this.showEditDialog = false;
        this.editWordId = null;
        this.editWordText = '';
        this.editWordMeaning = '';
    },

    async closeListeningModal() {
        const unsavedTabs = this.listeningTabs.filter(t => t.isDirty && (t.content || t.vocabularies?.length > 0));
        if (unsavedTabs.length > 0) {
            const confirmed = await this.showConfirmModal(
                'Thay đổi chưa lưu',
                `Bạn có ${unsavedTabs.length} tab chưa lưu. Bạn có chắc chắn muốn đóng không?`,
                '⚠️',
                'Đóng'
            );
            if (!confirmed) {
                return;
            }
        }
        this.resetListeningState();
        if (typeof this.currentStep !== 'undefined') {
            this.currentStep = 'options';
        }
    },

    isCurrentTabDirty() {
        if (!this.activeTabId) return false;
        const tab = this.listeningTabs.find(t => t.id === this.activeTabId);
        return tab ? tab.isDirty : false;
    },

    markCurrentTabAsDirty() {
        const tabIndex = this.listeningTabs.findIndex(t => t.id === this.activeTabId);
        if (tabIndex !== -1) {
            this.listeningTabs[tabIndex].isDirty = true;
        }
    },

    saveListeningStateToLocalStorage() {
        try {
            if (this.activeTabId) {
                const tabIndex = this.listeningTabs.findIndex(t => t.id === this.activeTabId);
                if (tabIndex !== -1) {
                    const container = document.getElementById('listening-text-content');
                    let currentContent = this.listeningContent;
                    if (container) {
                        const clone = container.cloneNode(true);
                        clone.querySelectorAll('sup').forEach(sup => sup.remove());
                        clone.querySelectorAll('mark').forEach(mark => {
                            const word = mark.getAttribute('data-word');
                            if (word) {
                                mark.replaceWith(document.createTextNode(word));
                            } else {
                                mark.replaceWith(document.createTextNode(mark.innerText));
                            }
                        });
                        currentContent = clone.innerText || clone.textContent || this.listeningContent;
                    }
                    this.listeningTabs[tabIndex].title = this.listeningTitle;
                    this.listeningTabs[tabIndex].content = currentContent;
                    this.listeningTabs[tabIndex].vocabularies = [...this.listeningVocabularies];
                    this.listeningTabs[tabIndex].topicId = this.selectedTopicId;
                    this.listeningTabs[tabIndex].lessonId = this.currentEditingLessonId;
                }
            }
            const state = {
                listeningTabs: this.listeningTabs,
                activeTabId: this.activeTabId,
                listeningStep: this.listeningStep,
                selectedTopicId: this.selectedTopicId,
            };
            localStorage.setItem('vocab_listening_state', JSON.stringify(state));
        } catch (e) {
            console.error('Error saving listening state:', e);
        }
    },
};