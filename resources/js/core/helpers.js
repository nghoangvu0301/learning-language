// core/helpers.js
// ─────────────────────────────────────────────
// CORE HELPERS: TOAST / LOADING / CONFIRMATION DIALOGS (DÙNG CHUNG)
// ─────────────────────────────────────────────

window.coreHelpers = {
    /**
     * Hiển thị toast thông báo
     */
    showToast(type, title, message, duration = 3000, duplicates = []) {
        if (this.toast.timeout) clearTimeout(this.toast.timeout);
        this.toast = { show: true, type, title, message, duplicates, timeout: null };
        this.toast.timeout = setTimeout(() => { this.toast.show = false; }, duration);
    },

    /**
     * Hiển thị overlay loading
     */
    showLoading(title = 'Đang xử lý...', message = 'Vui lòng chờ trong giây lát') {
        this.loadingDialog = { show: true, title, message };
    },

    /**
     * Ẩn overlay loading
     */
    hideLoading() {
        this.loadingDialog.show = false;
    },

    /**
     * Hiển thị modal xác nhận dùng Promise
     */
    showConfirmModal(title, message, icon = '', confirmText = 'Xác nhận') {
        return new Promise((resolve) => {
            this.confirmDialog = {
                show: true,
                title,
                message,
                icon,
                confirmText,
                isAlert: false,
                onConfirm: () => resolve(true),
                onCancel: () => resolve(false)
            };
        });
    },

    /**
     * Hiển thị modal thông báo dùng Promise
     */
    showAlertModal(title, message, icon = '', confirmText = 'Đồng ý') {
        return new Promise((resolve) => {
            this.confirmDialog = {
                show: true,
                title,
                message,
                icon,
                confirmText,
                isAlert: true,
                onConfirm: () => resolve(true),
                onCancel: () => resolve(true)
            };
        });
    },

    /**
     * Xác nhận xóa một mục
     */
    async confirmDelete(id, itemLabel = 'từ vựng') {
        const confirmed = await this.showConfirmModal(
            'Xác nhận xóa',
            `Bạn có chắc chắn muốn xóa ${itemLabel} này không? Hành động này không thể hoàn tác!`,
            'Xóa'
        );
        if (confirmed) {
            this.deleteItem(id);
        }
    },

    /**
     * Xác nhận xóa nhiều mục đã chọn
     */
    async confirmBulkDelete(itemLabel = 'từ vựng') {
        const count = this.selectedIds.length;
        const confirmed = await this.showConfirmModal(
            `Xóa ${count} ${itemLabel}`,
            `Bạn có chắc chắn muốn xóa ${count} ${itemLabel} đã chọn? Hành động này không thể hoàn tác!`,
            'Xóa tất cả'
        );
        if (confirmed) {
            this.bulkDelete();
        }
    },

    /**
     * Xác nhận xóa lịch sử
     */
    async confirmClearHistory(langLabel = 'luyện tập') {
        const confirmed = await this.showConfirmModal(
            'Xóa toàn bộ lịch sử',
            `Bạn có chắc chắn muốn xóa tất cả lịch sử ${langLabel}? Sau khi xóa, bạn có thể bắt đầu làm lại từ đầu.`,
            'Xóa lịch sử'
        );
        if (confirmed) {
            if (typeof this.clearHistory === 'function') {
                this.clearHistory();
            } else if (typeof this.clearExerciseHistory === 'function') {
                this.clearExerciseHistory();
            }
        }
    }
};