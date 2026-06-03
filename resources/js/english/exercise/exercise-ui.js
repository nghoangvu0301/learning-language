// modules/exercise/exercise-ui.js
// UI helpers - TÁCH TỪ vocab-exercise.js, GIỮ NGUYÊN CODE

window.exerciseUi = {
    // ========== TOAST METHODS ==========
    showToast(type, title, message, duration = 3000) {
        // Xóa toast cũ nếu có
        const existingToast = document.querySelector('.custom-toast');
        if (existingToast) {
            existingToast.remove();
        }
        
        // Tạo toast mới
        const toast = document.createElement('div');
        toast.className = `custom-toast fixed top-20 right-4 z-50 p-4 rounded-lg shadow-2xl transform transition-all duration-300 flex items-start gap-3 min-w-[300px] max-w-md animate-slide-in`;
        
        // Màu sắc theo loại
        const colors = {
            success: 'bg-green-500',
            error: 'bg-red-500',
            warning: 'bg-yellow-500',
            info: 'bg-blue-500'
        };
        
        const icons = {
            success: '✅',
            error: '❌',
            warning: '⚠️',
            info: 'ℹ️'
        };
        
        toast.classList.add(colors[type] || 'bg-gray-500');
        
        toast.innerHTML = `
            <div class="text-2xl">${icons[type] || '📢'}</div>
            <div class="flex-1">
                <div class="font-bold text-white text-sm">${title}</div>
                <div class="text-white text-xs opacity-90 mt-1">${message}</div>
            </div>
            <button class="text-white hover:text-gray-200 text-xl leading-none">×</button>
        `;
        
        document.body.appendChild(toast);
        
        // Nút đóng
        const closeBtn = toast.querySelector('button');
        closeBtn.onclick = () => toast.remove();
        
        // Tự động đóng
        setTimeout(() => {
            if (toast.parentNode) {
                toast.classList.add('animate-slide-out');
                setTimeout(() => toast.remove(), 300);
            }
        }, duration);
    },
    
    // ========== LOADING METHODS ==========
    showLoading(title, message) {
        // Xóa loading cũ nếu có
        const existingLoading = document.querySelector('.custom-loading');
        if (existingLoading) existingLoading.remove();
        
        const loadingDiv = document.createElement('div');
        loadingDiv.className = 'custom-loading fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-[9999]';
        loadingDiv.innerHTML = `
            <div class="bg-white rounded-2xl p-8 flex flex-col items-center shadow-2xl min-w-[300px]">
                <div class="animate-spin rounded-full h-16 w-16 border-b-4 border-green-500 mb-4"></div>
                <div class="text-xl font-bold text-gray-800">${title}</div>
                <div class="text-sm text-gray-500 mt-2">${message}</div>
            </div>
        `;
        document.body.appendChild(loadingDiv);
    },
    
    hideLoading() {
        const loadingDiv = document.querySelector('.custom-loading');
        if (loadingDiv) loadingDiv.remove();
    },
    

    
    // ========== LẤY MÀU CHO LOẠI TỪ ==========
    getTypeColor(type) {
        const colors = {
            'noun': 'bg-blue-100 text-blue-700',
            'verb': 'bg-green-100 text-green-700',
            'adj': 'bg-purple-100 text-purple-700',
            'adv': 'bg-orange-100 text-orange-700',
            'prep': 'bg-yellow-100 text-yellow-700',
            'conj': 'bg-pink-100 text-pink-700',
            'pron': 'bg-indigo-100 text-indigo-700',
            'interj': 'bg-red-100 text-red-700'
        };
        return colors[type] || 'bg-gray-100 text-gray-700';
    },
    
    // ========== LẤY ICON CHO LOẠI TỪ ==========
    getTypeIcon(type) {
        const icons = {
            'noun': '📦',
            'verb': '⚡',
            'adj': '🎨',
            'adv': '✨',
            'prep': '📍',
            'conj': '🔗',
            'pron': '👤',
            'interj': '😮'
        };
        return icons[type] || '📚';
    },
    
    // ========== HIỂN THỊ PHIÊN ÂM ==========
    formatPronunciation(pronunciation) {
        if (!pronunciation) return '';
        return `/ ${pronunciation} /`;
    },
    // ========== ADD CSS STYLES ==========

    // modules/exercise/exercise-ui.js
// Thêm vào trước dấu đóng ngoặc `}` của window.exerciseUi

    // ========== HELPER - LẤY TEXT OPTION THEO ID ==========
    getOptionTextById(optionId, options) {
        if (!optionId || !options) return 'Chưa trả lời';
        const option = options.find(opt => opt.id == optionId);
        return option ? option.option_text : 'Đáp án không xác định';
    },
    addToastStyles() {
        if (document.getElementById('toast-styles')) return;
        
        const style = document.createElement('style');
        style.id = 'toast-styles';
        style.textContent = `
            @keyframes slideIn {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            
            @keyframes slideOut {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(100%);
                    opacity: 0;
                }
            }
            
            .animate-slide-in {
                animation: slideIn 0.3s ease-out;
            }
            
            .animate-slide-out {
                animation: slideOut 0.3s ease-out;
            }
            
            @keyframes spin {
                from {
                    transform: rotate(0deg);
                }
                to {
                    transform: rotate(360deg);
                }
            }
            
            .animate-spin {
                animation: spin 1s linear infinite;
            }
        `;
        document.head.appendChild(style);
    }
};

// Tự động thêm styles khi load
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => window.exerciseUi.addToastStyles());
} else {
    window.exerciseUi.addToastStyles();
}