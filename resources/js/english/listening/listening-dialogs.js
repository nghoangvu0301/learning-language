// modules/listening/listening-dialogs.js
window.vocabListeningDialogs = {
    async saveWordMeaning() {
        if (!this.wordMeaning.trim()) {
            await this.showAlertModal('Lỗi', 'Vui lòng nhập nghĩa cho từ này');
            return;
        }
        const container = document.getElementById('listening-text-content');
        if (!container) return;
        const clone = container.cloneNode(true);
        clone.querySelectorAll('sup').forEach(sup => sup.remove());
        clone.querySelectorAll('mark').forEach(mark => {
            mark.replaceWith(document.createTextNode(mark.getAttribute('data-word') || mark.innerText));
        });
        const plainText = clone.innerText || clone.textContent;
        const tempId = Date.now() + Math.random();
        this.listeningVocabularies.push({
            id: tempId,
            word: this.currentWord,
            start_pos: this.currentStartPos,
            end_pos: this.currentEndPos,
            user_meaning: this.wordMeaning,
        });
        this.updateMarkedContent(plainText);
        this.showWordDialog = false;
        this.currentWord = '';
        this.wordMeaning = '';
        this.markCurrentTabAsDirty();
    },

    /**
     * Sửa nghĩa - CHỈ CẬP NHẬT LOCAL, KHÔNG GỌI API NGAY
     */
    async saveEditMeaning() {
        if (!this.editWordMeaning.trim()) {
            await this.showAlertModal('Lỗi', 'Vui lòng nhập nghĩa');
            return;
        }
        
        // Tìm và cập nhật trong danh sách local
        const vocab = this.listeningVocabularies.find(v => v.id == this.editWordId);
        if (vocab) {
            vocab.user_meaning = this.editWordMeaning;
            
            // Cập nhật lại giao diện
            const container = document.getElementById('listening-text-content');
            if (container) {
                const clone = container.cloneNode(true);
                clone.querySelectorAll('sup').forEach(sup => sup.remove());
                clone.querySelectorAll('mark').forEach(mark => {
                    mark.replaceWith(document.createTextNode(mark.getAttribute('data-word') || mark.innerText));
                });
                this.updateMarkedContent(clone.innerText || clone.textContent);
            }
            
            // Đánh dấu tab đã thay đổi
            this.markCurrentTabAsDirty();
            
            this.showToast('success', 'Đã cập nhật nghĩa! (sẽ được lưu khi lưu bài)', '', 2000);
        }
        
        this.showEditDialog = false;
    },

    /**
     * Xóa từ - CHỈ XÓA LOCAL, KHÔNG GỌI API NGAY
     */
    async deleteWordTooltip(wordId) {
        const confirmed = await this.showConfirmModal('Xác nhận xóa', 'Bạn có chắc chắn muốn xóa đánh dấu từ này không?', '🗑️', 'Xóa');
        if (!confirmed) return;
        
        const tooltip = document.querySelector('.listening-tooltip');
        if (tooltip) tooltip.remove();
        
        const index = this.listeningVocabularies.findIndex(v => v.id == wordId);
        if (index !== -1) {
            this.listeningVocabularies.splice(index, 1);
            
            const container = document.getElementById('listening-text-content');
            if (container) {
                const clone = container.cloneNode(true);
                clone.querySelectorAll('mark').forEach(mark => {
                    mark.replaceWith(document.createTextNode(mark.getAttribute('data-word') || mark.innerText));
                });
                this.updateMarkedContent(clone.innerText || clone.textContent);
            }
            
            this.markCurrentTabAsDirty();
            this.showToast('success', 'Đã xóa từ! (sẽ được lưu khi lưu bài)', '', 2000);
        }
    },

    showWordTooltip(element) {
        const oldTooltip = document.querySelector('.listening-tooltip');
        if (oldTooltip) oldTooltip.remove();
        const word = element.getAttribute('data-word');
        const meaning = element.getAttribute('data-meaning');
        const wordId = element.getAttribute('data-word-id');
        const tooltip = document.createElement('div');
        tooltip.className = 'listening-tooltip';
        tooltip.innerHTML = `
            <div class="tooltip-content">
                <div class="tooltip-word">${word}</div>
                <div class="tooltip-meaning">${meaning}</div>
                <div class="tooltip-actions">
                    <button class="tooltip-google" data-action="google">🌐 Dịch</button>
                    <button class="tooltip-edit" data-action="edit">✏️ Sửa</button>
                    <button class="tooltip-delete" data-action="delete">🗑️ Xóa</button>
                </div>
            </div>
        `;
        tooltip.querySelector('[data-action="google"]').addEventListener('click', () => {
            const data = window._alpineData || window.vocabManager;
            if (data && typeof data.openGoogleTranslatePopup === 'function') {
                data.openGoogleTranslatePopup(word);
            } else {
                const url = `https://translate.google.com/?sl=en&tl=vi&text=${encodeURIComponent(word)}&op=translate`;
                window.open(url, 'GoogleTranslatePopup', 'width=800,height=600,location=no,status=no');
            }
        });
        tooltip.querySelector('[data-action="edit"]').addEventListener('click', () => {
            tooltip.remove();
            const data = window._alpineData;
            if (!data) { console.error('Không tìm thấy Alpine data'); return; }
            data.editWordId = wordId;
            data.editWordText = word;
            data.editWordMeaning = meaning;
            data.showEditDialog = true;
        });
        tooltip.querySelector('[data-action="delete"]').addEventListener('click', async () => {
            const data = window._alpineData;
            if (!data) { console.error('Không tìm thấy Alpine data'); return; }
            const confirmed = await data.showConfirmModal('Xác nhận xóa', 'Bạn có chắc chắn muốn xóa đánh dấu từ này không?', '🗑️', 'Xóa');
            if (!confirmed) return;
            tooltip.remove();
            
            const index = data.listeningVocabularies.findIndex(v => v.id == wordId);
            if (index !== -1) {
                data.listeningVocabularies.splice(index, 1);
                const container = document.getElementById('listening-text-content');
                if (container) {
                    const clone = container.cloneNode(true);
                    clone.querySelectorAll('mark').forEach(mark => {
                        mark.replaceWith(document.createTextNode(mark.getAttribute('data-word') || mark.innerText));
                    });
                    window.vocabListening.updateMarkedContent.call(data, clone.innerText || clone.textContent);
                }
                const tabIndex = data.listeningTabs.findIndex(t => t.id === data.activeTabId);
                if (tabIndex !== -1) data.listeningTabs[tabIndex].isDirty = true;
                data.showToast('success', 'Đã xóa từ! (sẽ được lưu khi lưu bài)', '', 2000);
            }
        });
        const rect = element.getBoundingClientRect();
        tooltip.style.position = 'fixed';
        tooltip.style.top = `${rect.bottom + 5}px`;
        tooltip.style.left = `${rect.left}px`;
        document.body.appendChild(tooltip);
        setTimeout(() => {
            const closeHandler = (e) => {
                if (!tooltip.contains(e.target) && e.target !== element) {
                    tooltip.remove();
                    document.removeEventListener('click', closeHandler);
                }
            };
            document.addEventListener('click', closeHandler);
        }, 100);
    },
};