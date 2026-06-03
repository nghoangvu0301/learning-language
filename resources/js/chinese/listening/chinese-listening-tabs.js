// modules/chinese-listening/chinese-listening-tabs.js
window.chineseListeningTabs = {
    createNewTab() {
        const tabId = this.generateTabId();
        const newTab = {
            id: tabId,
            title: '',
            content: '',
            vocabularies: [],
            topicId: null,
            isNew: true,
            lessonId: null,
            isDirty: false,
        };
        this.listeningTabs.push(newTab);
        this.activeTabId = tabId;
        this.listeningTitle = '';
        this.listeningContent = '';
        this.listeningVocabularies = [];
        this.currentEditingLessonId = null;
        this.selectedTopicId = '';
        const container = document.getElementById('listening-text-content');
        if (container) {
            container.innerHTML = '';
        }
        this.listeningStep = 'editor';
        if (typeof this.saveListeningStateToLocalStorage === 'function') {
            this.saveListeningStateToLocalStorage();
        }
    },

    switchToTab(tabId) {
        const tab = this.listeningTabs.find(t => t.id === tabId);
        if (!tab) return;
        this.saveCurrentTabState();
        this.activeTabId = tabId;
        this.listeningTitle = tab.title || '';
        this.listeningContent = tab.content || '';
        this.listeningVocabularies = [...(tab.vocabularies || [])];
        this.currentEditingLessonId = tab.lessonId;
        this.selectedTopicId = tab.topicId || '';
        const container = document.getElementById('listening-text-content');
        if (container) {
            container.innerHTML = '';
            if (tab.content) {
                if (tab.vocabularies && tab.vocabularies.length > 0) {
                    this.updateMarkedContent(tab.content);
                } else {
                    container.innerText = tab.content;
                }
            }
        }
        this.listeningStep = 'editor';
        if (typeof this.saveListeningStateToLocalStorage === 'function') {
            this.saveListeningStateToLocalStorage();
        }
    },

    saveCurrentTabState() {
        if (!this.activeTabId) return;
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
        const tabIndex = this.listeningTabs.findIndex(t => t.id === this.activeTabId);
        if (tabIndex !== -1) {
            const existingTab = this.listeningTabs[tabIndex];
            const hasTitleChanged = this.listeningTitle !== (existingTab.title || '');
            const hasContentChanged = currentContent !== (existingTab.content || '');
            const hasVocabChanged = JSON.stringify(this.listeningVocabularies) !== JSON.stringify(existingTab.vocabularies || []);
            const hasTopicChanged = this.selectedTopicId !== (existingTab.topicId || '');
            const isActuallyDirty = hasTitleChanged || hasContentChanged || hasVocabChanged || hasTopicChanged;
            this.listeningTabs[tabIndex] = {
                ...existingTab,
                title: this.listeningTitle,
                content: currentContent,
                vocabularies: [...this.listeningVocabularies],
                lessonId: this.currentEditingLessonId,
                topicId: this.selectedTopicId,
                isDirty: isActuallyDirty,
            };
        }
    },

    async closeTab(tabId, event) {
        if (event) event.stopPropagation();
        const tabIndex = this.listeningTabs.findIndex(t => t.id === tabId);
        if (tabIndex === -1) return;
        const tab = this.listeningTabs[tabIndex];
        if (tab.isDirty && (tab.content || tab.vocabularies.length > 0)) {
            const confirmed = await this.showConfirmModal(
                'Thay đổi chưa lưu',
                `Tab "${tab.title || 'Chưa có tiêu đề'}" có thay đổi chưa lưu. Bạn có chắc muốn đóng?`,
                '⚠️',
                'Đóng tab'
            );
            if (!confirmed) {
                return;
            }
        }
        this.listeningTabs.splice(tabIndex, 1);
        if (this.listeningTabs.length === 0) {
            this.createNewTab();
            return;
        }
        const newActiveId = this.listeningTabs[Math.max(0, tabIndex - 1)].id;
        this.switchToTab(newActiveId);
        if (typeof this.saveListeningStateToLocalStorage === 'function') {
            this.saveListeningStateToLocalStorage();
        }
    },
};
