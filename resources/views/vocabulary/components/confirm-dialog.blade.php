{{-- ══════════════════════════════════════════
     COMPONENT: Confirm Dialog
     Gọi: this.confirmDialog = { show: true, title, message, onConfirm: () => ... }
══════════════════════════════════════════ --}}
<div x-show="confirmDialog.show"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 transform scale-90"
     x-transition:enter-end="opacity-100 transform scale-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100 transform scale-100"
     x-transition:leave-end="opacity-0 transform scale-95"
     class="fixed inset-0 flex items-center justify-center z-[1001]"
     style="background-color: rgba(0,0,0,0.5); backdrop-filter: blur(4px);"
     x-cloak>

    <div class="bg-white rounded-xl shadow-[0_20px_50px_rgba(0,0,0,0.6)] max-w-md w-full mx-4">
        <div class="p-6 text-center">
            <div class="text-6xl mb-4" x-text="confirmDialog.icon || '⚠️'"></div>
            <h3 class="text-xl font-bold text-gray-800 mb-2" x-text="confirmDialog.title"></h3>
            <p class="text-gray-600 text-sm mb-6" x-text="confirmDialog.message"></p>
            <div class="flex gap-3 justify-center">
                <button @click="if (confirmDialog.onConfirm) confirmDialog.onConfirm(); confirmDialog.show = false"
                        class="px-6 py-2 text-sm text-white rounded-lg font-semibold transition transform hover:scale-105 shadow-sm"
                        :class="confirmDialog.isAlert ? 'bg-teal-600 hover:bg-teal-700' : 'bg-red-600 hover:bg-red-700'">
                    <span x-text="confirmDialog.confirmText || 'Xác nhận'"></span>
                </button>
                <button x-show="!confirmDialog.isAlert"
                        @click="if (confirmDialog.onCancel) confirmDialog.onCancel(); confirmDialog.show = false"
                        class="px-6 py-2 text-sm bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg font-semibold transition transform hover:scale-105">
                    Hủy bỏ
                </button>
            </div>
        </div>
    </div>
</div>
