/**
 * core/base-ai-module.js
 * Module AI cơ sở - dùng chung cho English và Chinese.
 * Tạo các method xử lý AI extract dùng chung.
 * 
 * Cách dùng:
 *   - English: merge baseAiModule với config riêng
 *   - Chinese: merge baseAiModule với config riêng
 */
const baseAiModule = {
    // Config (subclass override)
    /** Tiền tố API endpoint: '/api/vocabularies' hoặc '/api/chinese/vocabularies' */
    apiPrefix: '/api/vocabularies',

    /** Hàm map item trước khi lưu (thêm pinyin, tone... cho Chinese) */
    mapItemForSave(item) {
        return { word: item.word, type: item.type, meaning: item.meaning };
    },

    // Methods dùng chung

    closeAiModal() {
        this.showAiModal = false;
    },

    handleFileSelect(event) {
        const file = event.target.files[0];
        if (file) this.loadImageFile(file);
    },

    handleImageDrop(event) {
        const file = event.dataTransfer.files[0];
        if (file && file.type.startsWith('image/')) this.loadImageFile(file);
    },

    loadImageFile(file) {
        this.aiImageMime = file.type || 'image/jpeg';
        const reader = new FileReader();
        reader.onload = (e) => {
            this.aiImagePreview = e.target.result;
            this.aiImageBase64 = e.target.result.split(',')[1];
        };
        reader.readAsDataURL(file);
        if (this.$refs?.fileInput) this.$refs.fileInput.value = '';
    },

    clearImage() {
        this.aiImagePreview = null;
        this.aiImageBase64 = null;
        this.aiResults = [];
        this.aiError = null;
    },

    async extractFromImage() {
        if (!this.aiImageBase64) return;
        this.aiLoading = true;
        this.aiResults = [];
        this.aiError = null;
        try {
            const response = await fetch(`${this.apiPrefix}/extract-image`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({
                    image: this.aiImageBase64,
                    mime_type: this.aiImageMime,
                    extra_instruction: this.aiExtraInstruction || '',
                }),
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.error || 'Phân tích thất bại');
            if (!Array.isArray(data) || data.length === 0) {
                this.aiError = 'AI không tìm thấy từ vựng nào trong ảnh. Thử ảnh khác có nhiều chữ hơn nhé!';
            } else {
                this.aiResults = data.map(item => ({ ...item, selected: true }));
            }
        } catch (error) {
            this.aiError = error.message;
        } finally {
            this.aiLoading = false;
        }
    },

    async extractFromText() {
        if (!this.aiTextInput?.trim()) return;
        this.aiLoading = true;
        this.aiResults = [];
        this.aiError = null;
        try {
            const response = await fetch(`${this.apiPrefix}/extract`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ text: this.aiTextInput }),
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.error || 'Phân tích thất bại');
            if (!Array.isArray(data) || data.length === 0) {
                this.aiError = 'AI không tìm thấy từ vựng nào. Hãy thử đoạn văn dài hơn hoặc khác nhé!';
            } else {
                this.aiResults = data.map(item => ({ ...item, selected: true }));
            }
        } catch (error) {
            this.aiError = error.message;
        } finally {
            this.aiLoading = false;
        }
    },

    selectAllAiResults() {
        this.aiResults.forEach(r => r.selected = true);
    },

    deselectAllAiResults() {
        this.aiResults.forEach(r => r.selected = false);
    },

    async saveAiResults() {
        const selected = this.aiResults.filter(r => r.selected);
        if (selected.length === 0) return;
        this.aiSaving = true;
        try {
            const response = await fetch(`${this.apiPrefix}/bulk`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({
                    items: selected.map(item => this.mapItemForSave(item)),
                }),
            });
            const result = await response.json();
            if (response.ok) {
                const saved = result.saved ?? selected.length;
                const skipped = result.skipped ?? 0;
                const dupWords = result.skipped_words ?? [];
                if (skipped > 0) {
                    this.showToast('warning', `Lưu ${saved} từ, bỏ qua ${skipped} từ trùng`, 'Các từ đã tồn tại:', 7000, dupWords);
                } else {
                    this.showToast('success', 'Lưu thành công!', `Đã thêm ${saved} từ vựng từ AI.`, 3000);
                }
                this.aiResults = this.aiResults.map(r =>
                    r.selected ? { ...r, selected: false, saved: true } : r
                );
                if (this.currentStep === 'list' && typeof this.loadList === 'function') {
                    await this.loadList();
                }
            } else {
                throw new Error(result.message || 'Lưu thất bại');
            }
        } catch (error) {
            this.showToast('error', 'Lưu thất bại', error.message, 3000);
        } finally {
            this.aiSaving = false;
        }
    },
};

export default baseAiModule;