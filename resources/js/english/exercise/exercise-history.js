// modules/exercise/exercise-history.js
// ─────────────────────────────────────────────
// EXERCISE HISTORY - ENGLISH (CLIENT-FIRST)
// ─────────────────────────────────────────────

window.exerciseHistory = {
    async loadHistory() {
        this.currentStep = 'exercise-history';
        this.saveState();
        this.historyLoading = true;
        this.historyList = [];

        try {
            const res = await fetch('/api/exercises/history', {
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            if (res.ok) {
                this.historyList = data.data || data;
            } else {
                throw new Error(data.message || 'Không thể tải lịch sử');
            }
        } catch (e) {
            this.showToast('error', 'Lỗi', e.message);
        } finally {
            this.historyLoading = false;
        }
    },

    closeHistory() {
        this.currentStep = 'options';
        this.historyList = [];
        this.saveState();
    },

    async viewDetail(sessionId) {
        this.loadingDetailSessionId = sessionId;
        try {
            const res = await fetch(`/api/exercises/${sessionId}`, {
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();

            if (res.ok) {
                this.historyDetailSession = data.session;
                this.historyDetailItems = data.questions || data.items || [];
                this.currentStep = 'exercise-detail';
                this.saveState();
            } else {
                throw new Error(data.message || 'Không thể tải chi tiết');
            }
        } catch (e) {
            this.showToast('error', 'Lỗi', e.message);
        } finally {
            this.loadingDetailSessionId = null;
        }
    },

    viewHistoryDetail(sessionId) {
        this.viewDetail(sessionId);
    },

    closeDetail() {
        this.currentStep = 'exercise-history';
        this.historyDetailSession = null;
        this.historyDetailItems = [];
        this.saveState();
        this.loadHistory();
    },

    async clearHistory(sessionType = 'all') {
        let typeText = 'TẤT CẢ';
        if (sessionType === 'fill') typeText = 'Điền từ';
        else if (sessionType === 'mcq') typeText = 'Trắc nghiệm';

        this.confirmAction('Xác nhận', `Bạn có chắc chắn muốn xóa lịch sử tiếng Anh của chế độ: ${typeText}?`, async () => {
            this.showLoading('Đang xóa...', '');
            try {
                const res = await fetch('/api/exercises/history/clear', { 
                    method: 'DELETE',
                    headers: { 
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        session_type: sessionType
                    })
                });
                const data = await res.json();
                this.hideLoading();
                if (res.ok) {
                    this.showToast('success', 'Thành công', data.message);
                    this.loadHistory();
                } else {
                    throw new Error(data.message || 'Lỗi không xác định');
                }
            } catch (e) {
                this.hideLoading();
                this.showToast('error', 'Lỗi', e.message);
            }
        });
    },

    // Helper tương thích cho confirm helper
    confirmAction(title, message, onConfirm) {
        this.confirmDialog = {
            show: true,
            title,
            message,
            onConfirm
        };
    },

    async showVersions(sessionId) {
        this.showVersionsModal = true;
        this.showLoading('Đang tải...', 'Đang tải danh sách phiên bản');
        try {
            const response = await fetch(`/api/exercises/${sessionId}/versions`);
            const data = await response.json();
            this.versionsList = data;
        } catch (error) {
            console.error('Load versions error:', error);
            this.showToast('error', 'Lỗi!', error.message, 3000);
        } finally {
            this.hideLoading();
        }
    },

    closeVersionsModal() {
        this.showVersionsModal = false;
        this.versionsList = [];
    },

    async redoFromHistory(session) {
        // 🔥 ĐẶT ĐÚNG FORMAT (mcq/fill) từ scoring_mode của session lịch sử
        const scoringMode = (session.scoring_mode || 'mcq').toLowerCase();
        this.exerciseFormat = scoringMode === 'fill' ? 'fill' : 'mcq';
        this.exerciseSessionType = scoringMode === 'fill' ? 'fill' : 'mcq';
        this.exerciseRedoSessionId = session.id;
        await this.startExercise(session.session_type || 'mcq');
    }
};
