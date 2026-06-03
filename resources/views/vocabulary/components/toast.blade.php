{{-- ══════════════════════════════════════════
     COMPONENT: Toast Notification
     Dùng chung toàn app vocabulary
     Gọi: this.showToast(type, title, message, duration, duplicates)
     type: 'success' | 'error' | 'info' | 'warning'
══════════════════════════════════════════ --}}
<div x-show="toast.show"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 transform scale-90 translate-y-10"
     x-transition:enter-end="opacity-100 transform scale-100 translate-y-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100 transform scale-100"
     x-transition:leave-end="opacity-0 transform scale-95"
     class="fixed inset-0 flex items-center justify-center z-[1001]"
     style="background-color: rgba(0,0,0,0.5); backdrop-filter: blur(4px);"
     x-cloak>

    <div class="bg-white rounded-3xl shadow-[0_20px_50px_rgba(0,0,0,0.6)] max-w-md w-full mx-4"
         :class="{
            'border-t-8 border-green-500': toast.type === 'success',
            'border-t-8 border-red-500':   toast.type === 'error',
            'border-t-8 border-blue-500':  toast.type === 'info',
            'border-t-8 border-yellow-500':toast.type === 'warning'
         }">

        <div class="p-6 text-center">
            <div class="text-6xl mb-4">
                <span x-show="toast.type === 'success'">✅</span>
                <span x-show="toast.type === 'error'">❌</span>
                <span x-show="toast.type === 'info'">ℹ️</span>
                <span x-show="toast.type === 'warning'">⚠️</span>
            </div>
            <h3 class="text-2xl font-bold mb-2"
                :class="{
                    'text-green-600':  toast.type === 'success',
                    'text-red-600':    toast.type === 'error',
                    'text-blue-600':   toast.type === 'info',
                    'text-yellow-600': toast.type === 'warning'
                }"
                x-text="toast.title">
            </h3>
            <p class="text-gray-600 text-lg" x-text="toast.message"></p>

            {{-- Danh sách từ trùng (nếu có) --}}
            <div x-show="toast.duplicates && toast.duplicates.length > 0"
                 class="mt-4 text-left bg-yellow-50 rounded-2xl p-4">
                <p class="text-sm font-bold text-yellow-700 mb-2">Các từ bị bỏ qua do trùng:</p>
                <div class="flex flex-wrap gap-2">
                    <template x-for="w in toast.duplicates" :key="w">
                        <span class="bg-yellow-200 text-yellow-800 text-sm font-semibold px-3 py-1 rounded-full"
                              x-text="w">
                        </span>
                    </template>
                </div>
            </div>
        </div>

        <div class="p-6 bg-gray-50 rounded-b-2xl flex justify-center">
            <button @click="toast.show = false"
                    class="px-6 py-2 rounded-xl font-semibold transition transform hover:scale-105"
                    :class="{
                        'bg-green-500  hover:bg-green-600  text-white': toast.type === 'success',
                        'bg-red-500    hover:bg-red-600    text-white': toast.type === 'error',
                        'bg-blue-500   hover:bg-blue-600   text-white': toast.type === 'info',
                        'bg-yellow-500 hover:bg-yellow-600 text-white': toast.type === 'warning'
                    }">
                Đóng
            </button>
        </div>
    </div>
</div>
