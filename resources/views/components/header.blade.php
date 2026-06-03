<header class="h-16 bg-white dark:bg-slate-900 border-b border-gray-200 dark:border-slate-700 shadow-sm px-6 flex items-center justify-between z-50 flex-shrink-0">
    <a href="{{ route('app.index') }}" class="flex items-center gap-2 group transition-transform hover:scale-105">
        <div class="w-8 h-8 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-lg flex items-center justify-center shadow-[0_4px_12px_rgba(0,0,0,0.45)]">
            <span class="text-white font-black text-xl leading-none">E</span>
        </div>
        <span class="text-xl font-black bg-clip-text text-transparent bg-gradient-to-r from-gray-800 to-gray-600 dark:from-gray-100 dark:to-gray-300 tracking-tight">EliteApp</span>
    </a>
    <div class="flex items-center gap-4">
        <div class="relative">
            <button @click="userMenu = !userMenu"
                    class="flex items-center gap-2 hover:bg-gray-100 dark:hover:bg-slate-800 rounded-full py-1 px-1 pr-3 transition-colors border border-transparent hover:border-gray-200 dark:hover:border-slate-700">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-100 to-indigo-100 dark:from-blue-900/30 dark:to-indigo-900/30 flex items-center justify-center text-indigo-700 dark:text-indigo-300 font-bold text-sm shadow-sm border border-white dark:border-slate-700">
                    <span x-text="userInitial"></span>
                </div>
                <span class="text-sm font-bold text-gray-700 dark:text-gray-200 max-w-[100px] truncate hidden md:block" x-text="userName"></span>
                <svg class="w-4 h-4 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div x-show="userMenu" @click.outside="userMenu = false" x-cloak
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="transform opacity-0 scale-95"
                 x-transition:enter-end="transform opacity-100 scale-100"
                 class="absolute right-0 mt-3 w-56 bg-white dark:bg-slate-900 rounded-2xl shadow-[0_15px_30px_rgba(0,0,0,0.55)] border border-gray-100 dark:border-slate-700 py-2 z-50 overflow-hidden">
                <div class="px-4 py-3 bg-gray-50 dark:bg-slate-800 border-b border-gray-100 dark:border-slate-700">
                    <p class="font-bold text-gray-800 dark:text-gray-100 text-sm truncate" x-text="userName"></p>
                    <p class="text-gray-500 dark:text-gray-400 text-xs font-medium mt-0.5" x-text="'ID: ' + (localStorage.getItem('user_id') || 'Guest')"></p>
                </div>
                <a href="{{ route('app.profile') }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 hover:text-indigo-600 dark:hover:text-indigo-300 transition-colors">
                    <span class="text-lg">👤</span> Tài khoản của tôi
                </a>
                <div class="border-t border-gray-100 dark:border-slate-700 mt-1">
                    <button onclick="logout()"
                            class="w-full flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/30 transition-colors text-left">
                        <span class="text-lg">🚪</span> Đăng xuất
                    </button>
                </div>
            </div>
        </div>
    </div>
</header>
