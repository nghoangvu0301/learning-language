// modules/chinese-crud.js
// ─────────────────────────────────────────────
// CRUD TIẾNG TRUNG
// ─────────────────────────────────────────────

window.chineseCrud = {
    async loadList(page = 1) {
        this.currentStep = 'list';
        this.vocabLoading = true;
        try {
            const url = `/api/chinese/vocabularies?filter=${this.vocabFilter}&per_page=${this.vocabPerPage}&page=${page}&sort_by=${this.vocabSortBy}&sort_order=${this.vocabSortOrder}`;
            const res = await fetch(url);
            const result = await res.json();
            if (result.success) {
                this.vocabList = result.data.data;
                this.vocabPagination = result.data;
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            this.showToast('error', 'Lỗi', error.message);
        } finally {
            this.vocabLoading = false;
        }
    },

    closeList() {
        this.currentStep = 'options';
        this.selectedIds = [];
    },

    toggleSelect(id) {
        const idx = this.selectedIds.indexOf(id);
        if (idx === -1) this.selectedIds.push(id);
        else this.selectedIds.splice(idx, 1);
    },

    isAllSelected() {
        return this.vocabList.length > 0 && this.selectedIds.length === this.vocabList.length;
    },

    toggleSelectAll() {
        if (this.isAllSelected()) this.selectedIds = [];
        else this.selectedIds = this.vocabList.map(item => item.id);
    },

    addRow() {
        this.rows.push({ word: '', pinyin: '', type: 'noun', meaning: '', tone: null, radical_id: null });
    },

    removeRow(index) {
        if (this.rows.length > 1) this.rows.splice(index, 1);
        else this.rows[0] = { word: '', pinyin: '', type: 'noun', meaning: '', tone: null, radical_id: null };
    },

    async saveAll() {
        const dataToSave = this.rows.filter(r => r.word?.trim() && r.meaning?.trim());
        if (dataToSave.length === 0) return this.showToast('warning', 'Thiếu dữ liệu', 'Vui lòng nhập ít nhất 1 từ!');
        
        this.vocabSaving = true;
        try {
            const res = await fetch('/api/chinese/vocabularies/bulk', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ items: dataToSave })
            });
            const result = await res.json();
            if (res.ok) {
                this.showToast('success', 'Thành công', result.message);
                this.rows = [{ word: '', pinyin: '', type: 'noun', meaning: '', tone: null, radical_id: null }];
                this.showAddModal = false;
                if (this.currentStep === 'list') this.loadList();
            } else {
                throw new Error(result.message || 'Lỗi lưu từ vựng');
            }
        } catch (error) {
            this.showToast('error', 'Lỗi', error.message);
        } finally {
            this.vocabSaving = false;
        }
    },

    startEdit(item) {
        this.editingId = item.id;
        this.editForm = { word: item.word, pinyin: item.pinyin, type: item.type, meaning: item.meaning, tone: item.tone, radical_id: item.radical_id };
    },

    cancelEdit() {
        this.editingId = null;
    },

    async updateItem(id) {
        this.vocabUpdating = true;
        try {
            const res = await fetch(`/api/chinese/vocabularies/${id}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(this.editForm)
            });
            if (res.ok) {
                this.showToast('success', 'Thành công', 'Đã cập nhật');
                this.cancelEdit();
                this.loadList(this.vocabPagination?.current_page || 1);
            } else {
                const result = await res.json();
                throw new Error(result.message || 'Lỗi cập nhật');
            }
        } catch (error) {
            this.showToast('error', 'Lỗi', error.message);
        } finally {
            this.vocabUpdating = false;
        }
    },

    async deleteItem(id) {
        this.showLoading('Đang xóa', '');
        try {
            const res = await fetch(`/api/chinese/vocabularies/${id}`, { method: 'DELETE' });
            this.hideLoading();
            if (res.ok) {
                this.showToast('success', 'Thành công', 'Đã xóa');
                this.loadList(this.vocabPagination?.current_page || 1);
            } else {
                throw new Error('Xóa thất bại');
            }
        } catch (error) {
            this.hideLoading();
            this.showToast('error', 'Lỗi', error.message);
        }
    },

    async bulkDelete() {
        if (this.selectedIds.length === 0) return;
        this.showLoading('Đang xóa', '');
        try {
            const res = await fetch('/api/chinese/vocabularies/bulk-delete', {
                method: 'DELETE',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ ids: this.selectedIds })
            });
            this.hideLoading();
            if (res.ok) {
                this.selectedIds = [];
                this.showToast('success', 'Thành công', 'Đã xóa các từ đã chọn');
                this.loadList(this.vocabPagination?.current_page || 1);
            } else {
                throw new Error('Lỗi xóa nhiều từ');
            }
        } catch (error) {
            this.hideLoading();
            this.showToast('error', 'Lỗi', error.message);
        }
    },

    async changeVocabFilter(filter) { this.vocabFilter = filter; await this.loadList(1); },
    async changeVocabPerPage(perPage) { this.vocabPerPage = perPage; await this.loadList(1); },
    async changeVocabSort(field) {
        if (this.vocabSortBy === field) {
            this.vocabSortOrder = this.vocabSortOrder === 'asc' ? 'desc' : 'asc';
        } else {
            this.vocabSortBy = field;
            this.vocabSortOrder = 'asc';
        }
        await this.loadList(1);
    }
};