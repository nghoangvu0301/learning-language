// modules/vocab-crud.js
// ─────────────────────────────────────────────
// CRUD DANH SÁCH TỪ VỰNG TIẾNG ANH
// ─────────────────────────────────────────────
window.vocabCrud = {

async loadList(page = 1) {
    this.currentStep = 'list';
    this.saveState();
    this.vocabLoading = true;
    this.editingId = null;
    this.selectedIds = [];
    
    try {
        const url = `/api/vocabularies?filter=${this.vocabFilter}&per_page=${this.vocabPerPage}&page=${page}&sort_by=${this.vocabSortBy}&sort_order=${this.vocabSortOrder}`;
        const response = await fetch(url);
        const result = await response.json();
        
        if (result.success) {
            const paginatedData = result.data;
            
            this.vocabList = paginatedData.data;
            this.vocabPagination = {
                current_page: paginatedData.current_page,
                last_page: paginatedData.last_page,
                per_page: paginatedData.per_page,
                total: paginatedData.total,
                from: paginatedData.from,
                to: paginatedData.to
            };
            
            this.showToast('success', 'Thành công!', `Đã tải ${this.vocabList.length} từ vựng`, 2000);
        } else {
            throw new Error(result.message || 'Lỗi tải dữ liệu');
        }
    } catch (error) {
        console.error('Load list error:', error);
        this.showToast('error', 'Lỗi kết nối', 'Không thể kết nối đến máy chủ!', 4000);
        this.vocabList = [];
        this.vocabPagination = null;
    } finally {
        this.vocabLoading = false;
    }
},

async changeVocabFilter(filter) {
    this.vocabFilter = filter;
    await this.loadList(1);
},

async changeVocabPerPage(perPage) {
    this.vocabPerPage = perPage;
    await this.loadList(1);
},

async goToPage(page) {
    if (page < 1 || page > this.vocabPagination?.last_page) return;
    await this.loadList(page);
},

async prevPage() {
    if (this.vocabPagination && this.vocabPagination.current_page > 1) {
        await this.loadList(this.vocabPagination.current_page - 1);
    }
},

async nextPage() {
    if (this.vocabPagination && this.vocabPagination.current_page < this.vocabPagination.last_page) {
        await this.loadList(this.vocabPagination.current_page + 1);
    }
},

async changeSort(sortBy, sortOrder) {
    this.vocabSortBy = sortBy;
    this.vocabSortOrder = sortOrder;
    await this.loadList(1);
},

async toggleSortOrder(field) {
    if (this.vocabSortBy === field) {
        this.vocabSortOrder = this.vocabSortOrder === 'asc' ? 'desc' : 'asc';
    } else {
        this.vocabSortBy = field;
        this.vocabSortOrder = 'asc';
    }
    await this.loadList(1);
},

    // Checkbox helpers
    toggleSelect(id) {
        const idx = this.selectedIds.indexOf(id);
        if (idx === -1) this.selectedIds.push(id);
        else            this.selectedIds.splice(idx, 1);
    },

    isAllSelected() {
        return this.vocabList.length > 0 && this.selectedIds.length === this.vocabList.length;
    },

    toggleSelectAll() {
        if (this.isAllSelected()) this.selectedIds = [];
        else                      this.selectedIds = this.vocabList.map(item => item.id);
    },

    // Inline edit
    startEdit(item) {
        this.editingId = item.id;
        this.editForm  = { word: item.word, type: item.type, meaning: item.meaning };
    },

    cancelEdit() {
        this.editingId = null;
        this.editForm  = { word: '', type: '', meaning: '' };
    },

    async updateItem(id) {
        if (!this.editForm.word.trim()) {
            this.showToast('warning', 'Thiếu thông tin', 'Từ gốc không được để trống!', 2500);
            return;
        }
        if (!this.editForm.meaning.trim()) {
            this.showToast('warning', 'Thiếu thông tin', 'Nghĩa của từ không được để trống!', 2500);
            return;
        }
        this.vocabUpdating = true;
        try {
            const response = await fetch(`/api/vocabularies/${id}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify(this.editForm),
            });
            if (response.ok) {
                const result = await response.json();
                const index  = this.vocabList.findIndex(item => item.id === id);
                if (index !== -1) this.vocabList[index] = result.data || result;
                this.showToast('success', 'Cập nhật thành công!', `Từ "${this.editForm.word}" đã được cập nhật.`, 2500);
                this.cancelEdit();
            } else {
                const error = await response.json();
                throw new Error(error.message || 'Cập nhật thất bại');
            }
        } catch (error) {
            this.showToast('error', 'Cập nhật thất bại', error.message, 3000);
        } finally {
            this.vocabUpdating = false;
        }
    },

    // Add rows
    addRow() {
        this.rows.push({ word: '', type: 'noun', meaning: '' });
    },

    removeRow(index) {
        if (this.rows.length > 1) this.rows.splice(index, 1);
        else                      this.rows[0] = { word: '', type: 'noun', meaning: '' };
    },

    async saveAll() {
        const dataToSave = this.rows.filter(r => r.word?.trim() && r.meaning?.trim());
        if (dataToSave.length === 0) {
            this.showToast('warning', 'Không có dữ liệu', 'Vui lòng nhập ít nhất 1 từ!', 2500);
            return;
        }
        this.vocabSaving = true;
        try {
            const response = await fetch('/api/vocabularies/bulk', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ items: dataToSave }),
            });
            const result   = await response.json();
            if (response.ok) {
                const saved    = result.saved    ?? 0;
                const skipped  = result.skipped  ?? 0;
                const dupWords = result.skipped_words ?? [];
                if (saved > 0 && skipped === 0) {
                    this.showToast('success', 'Lưu thành công!', `Đã thêm ${saved} từ vựng mới.`, 3000);
                } else if (saved > 0 && skipped > 0) {
                    this.showToast('warning', `Lưu ${saved} từ, bỏ qua ${skipped} từ trùng`, 'Các từ bên dưới đã tồn tại trong danh sách:', 8000, dupWords);
                } else if (saved === 0 && skipped > 0) {
                    this.showToast('error', 'Tất cả từ đã tồn tại!', `${skipped} từ dưới đây đều đã có trong danh sách:`, 8000, dupWords);
                    this.vocabSaving = false;
                    return;
                }
                this.rows         = [{ word: '', type: 'noun', meaning: '' }];
                this.showAddModal = false;
                if (this.currentStep === 'list') await this.loadList();
            } else {
                throw new Error(result.message || 'Lỗi không xác định');
            }
        } catch (error) {
            this.showToast('error', 'Lưu thất bại', error.message, 3000);
        } finally {
            this.vocabSaving = false;
        }
    },

    // Delete
    async deleteItem(id) {
        const deletedWord = this.vocabList.find(item => item.id === id)?.word || 'Từ vựng';
        this.showLoading('Đang xóa...', `Đang xóa từ "${deletedWord}"`);
        try {
            const response = await fetch(`/api/vocabularies/${id}`, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json' },
            });
            this.hideLoading();
            if (response.ok) {
                this.vocabList   = this.vocabList.filter(item => item.id !== id);
                this.selectedIds = this.selectedIds.filter(sid => sid !== id);
                this.showToast('success', 'Xóa thành công!', `"${deletedWord}" đã được xóa khỏi danh sách.`, 2500);
                if (this.editingId === id) this.cancelEdit();
            } else {
                const error = await response.json();
                throw new Error(error.message || 'Xóa thất bại');
            }
        } catch (error) {
            this.hideLoading();
            this.showToast('error', 'Xóa thất bại', error.message, 3000);
        }
    },

async bulkDelete() {
    const ids = [...this.selectedIds];
    const count = ids.length;
    if (count === 0) return;
    
    this.showLoading('Đang xóa...', `Đang xóa ${count} từ vựng đã chọn`);
    try {
        const numericIds = ids.map(id => parseInt(id));
        
        const response = await fetch('/api/vocabularies/bulk-delete', {
            method: 'DELETE',
            headers: { 
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ ids: numericIds }),
        });
        
        const result = await response.json();
        
        this.hideLoading();
        if (response.ok) {
            this.vocabList = this.vocabList.filter(item => !ids.includes(item.id));
            this.selectedIds = [];
            this.showToast('success', 'Xóa thành công!', `Đã xóa ${result.deleted ?? count} từ vựng.`, 3000);
        } else {
            throw new Error(result.message || 'Xóa hàng loạt thất bại');
        }
    } catch (error) {
        console.error('Bulk delete error:', error);
        this.hideLoading();
        this.showToast('error', 'Xóa thất bại', error.message, 3000);
    }
},

closeList() {
    this.currentStep = 'options';
    this.selectedIds = [];
    this.clearHash();
    this.saveState();
},
};