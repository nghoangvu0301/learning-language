// modules/chinese-listening/chinese-listening-api.js
window.chineseListeningApi = {
    async loadListeningLessons() {
        this.listeningLessonsLoading = true;
        try {
            const response = await fetch('/api/listening/lessons?language=chinese');
            const data = await response.json();
            this.listeningLessons = data.lessons || [];
        } catch (error) {
            console.error('Lỗi tải bài học:', error);
        } finally {
            this.listeningLessonsLoading = false;
        }
    },

    async deleteListeningLesson(lessonId) {
        const confirmed = await this.showConfirmModal('Xác nhận xóa', 'Bạn có chắc chắn muốn xóa bài học này không?', '🗑️', 'Xóa');
        if (!confirmed) return;
        try {
            const response = await fetch(`/api/listening/lesson/${lessonId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                }
            });
            if (response.ok) {
                this.showToast('success', 'Xóa thành công!', '', 2000);
                this.loadListeningLessons();
            }
        } catch (error) {
            this.showToast('error', 'Lỗi!', 'Không thể xóa bài học', 3000);
        }
    },

    async openLessonInNewTab(lessonId) {
        const existingTab = this.listeningTabs.find(t => t.lessonId === lessonId);
        if (existingTab) {
            this.switchToTab(existingTab.id);
            return;
        }
        this.listeningLoading = true;
        try {
            const response = await fetch(`/api/listening/lesson/${lessonId}`);
            const data = await response.json();
            if (data.lesson) {
                const tabId = this.generateTabId();
                const newTab = {
                    id: tabId,
                    title: data.lesson.title || '',
                    content: data.lesson.content,
                    vocabularies: (data.lesson.word_meanings || []).map(v => ({
                        id: v.id,
                        word: v.word,
                        start_pos: v.start_pos,
                        end_pos: v.end_pos,
                        user_meaning: v.user_meaning,
                    })),
                    topicId: data.lesson.topic_id || null,
                    isNew: false,
                    lessonId: data.lesson.id,
                    isDirty: false,
                };
                this.listeningTabs.push(newTab);
                const container = document.getElementById('listening-text-content');
                if (container) {
                    container.innerHTML = '';
                }
                this.switchToTab(tabId);
            }
        } catch (error) {
            console.error('Lỗi mở bài học:', error);
            this.showToast('error', 'Lỗi!', 'Không thể mở bài học', 3000);
        } finally {
            this.listeningLoading = false;
        }
    },

    async saveCurrentTab() {
        const container = document.getElementById('listening-text-content');
        if (!container) {
            await this.showAlertModal('Lỗi', 'Vui lòng nhập nội dung đoạn văn');
            return;
        }
        const clone1 = container.cloneNode(true);
        clone1.querySelectorAll('sup').forEach(sup => sup.remove());
        clone1.querySelectorAll('mark').forEach(mark => {
            const word = mark.getAttribute('data-word');
            if (word) {
                mark.replaceWith(document.createTextNode(word));
            } else {
                mark.replaceWith(document.createTextNode(mark.innerText));
            }
        });
        const plainContent = clone1.innerText || clone1.textContent;
        if (!plainContent.trim()) {
            await this.showAlertModal('Lỗi', 'Vui lòng nhập nội dung đoạn văn');
            return;
        }
        this.listeningSaving = true;
        try {
            const url = this.currentEditingLessonId 
                ? `/api/listening/lesson/${this.currentEditingLessonId}`
                : '/api/listening/save';
            const method = this.currentEditingLessonId ? 'PUT' : 'POST';
            const response = await fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                },
                body: JSON.stringify({
                    title: this.listeningTitle || 'Bài luyện nghe ' + new Date().toLocaleString('vi-VN'),
                    content: plainContent,
                    topic_id: this.selectedTopicId || null,
                    vocabularies: this.listeningVocabularies,
                    language: 'chinese'
                })
            });
            const data = await response.json();
            if (response.ok && data.success) {
                this.showToast('success', 'Lưu thành công!', 'Bài học đã được lưu lại', 2000);
                const tabIndex = this.listeningTabs.findIndex(t => t.id === this.activeTabId);
                if (tabIndex !== -1) {
                    this.listeningTabs[tabIndex] = {
                        ...this.listeningTabs[tabIndex],
                        title: this.listeningTitle,
                        content: plainContent,
                        vocabularies: [...this.listeningVocabularies],
                        lessonId: data.lesson?.id,
                        topicId: this.selectedTopicId || null,
                        isNew: false,
                        isDirty: false,
                    };
                    this.currentEditingLessonId = data.lesson?.id;
                }
                if (typeof this.saveListeningStateToLocalStorage === 'function') {
                    this.saveListeningStateToLocalStorage();
                }
                await this.loadListeningLessons();
            } else {
                throw new Error(data.message || 'Lưu thất bại');
            }
        } catch (error) {
            this.showToast('error', 'Lỗi!', error.message, 3000);
        } finally {
            this.listeningSaving = false;
        }
    },

    async loadListeningTopics() {
        try {
            const response = await fetch('/api/listening/topics?language=chinese');
            const data = await response.json();
            this.listeningTopics = data.topics || [];
        } catch (error) {
            console.error('Lỗi tải chủ đề:', error);
        }
    },

    async createNewTopic() {
        if (!this.newTopicName || !this.newTopicName.trim()) {
            this.showToast('error', 'Lỗi', 'Vui lòng nhập tên chủ đề', 3000);
            return;
        }
        try {
            const response = await fetch('/api/listening/topics', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                },
                body: JSON.stringify({
                    name: this.newTopicName.trim(),
                    language: 'chinese'
                })
            });
            const data = await response.json();
            if (response.ok && data.success) {
                this.showToast('success', 'Tạo thành công!', 'Đã tạo chủ đề mới', 2000);
                this.newTopicName = '';
                await this.loadListeningTopics();
            } else {
                throw new Error(data.message || 'Tạo chủ đề thất bại');
            }
        } catch (error) {
            this.showToast('error', 'Lỗi!', error.message, 3000);
        }
    },

    async deleteTopic(topicId) {
        const confirmed = await this.showConfirmModal('Xác nhận xóa', 'Xóa chủ đề sẽ không xóa các bài học bên trong. Bạn có muốn tiếp tục?', '🗑️', 'Xóa');
        if (!confirmed) return;
        try {
            const response = await fetch(`/api/listening/topic/${topicId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                }
            });
            if (response.ok) {
                this.showToast('success', 'Xóa thành công chủ đề!', '', 2000);
                if (this.selectedLibraryTopicId === topicId) {
                    this.selectedLibraryTopicId = 'all';
                }
                if (this.selectedTopicId === topicId) {
                    this.selectedTopicId = '';
                    this.markCurrentTabAsDirty();
                    if (typeof this.saveListeningStateToLocalStorage === 'function') {
                        this.saveListeningStateToLocalStorage();
                    }
                }
                await this.loadListeningTopics();
                await this.loadListeningLessons();
            }
        } catch (error) {
            this.showToast('error', 'Lỗi!', 'Không thể xóa chủ đề', 3000);
        }
    },
};
