<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Elite App — Học tiếng Anh thông minh')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #020617 !important; }
        [x-cloak] { display: none !important; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: rgba(15, 23, 42, 0.5); }
        ::-webkit-scrollbar-thumb { background: #475569; border-radius: 10px; }
    </style>
    @stack('head')
</head>
<body class="bg-slate-950 text-gray-100">
 
    {{-- ── NAVBAR PUBLIC ───────────────────────────────────────────── --}}
    <header class="sticky top-0 z-50 bg-slate-950/90 backdrop-blur-md border-b border-slate-800/60 shadow-lg shadow-black/10"
            x-data="{ mobileOpen: false }">
        <nav class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
 
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                <div class="w-9 h-9 bg-gradient-to-br from-slate-600 to-slate-700 rounded-xl flex items-center justify-center shadow-lg group-hover:shadow-blue-500/20 transition-shadow">
                    <span class="text-white font-black text-xl leading-none">E</span>
                </div>
                <span class="text-lg font-black text-white italic tracking-tight uppercase group-hover:text-blue-400 transition-colors">
                    Elite App
                </span>
            </a>
 
            {{-- Desktop menu --}}
            <div class="hidden md:flex items-center gap-8">
                <a href="#features"
                   class="text-slate-400 hover:text-blue-400 font-medium transition-colors text-sm">
                    Tính năng
                </a>
                <a href="{{ route('about') }}"
                   class="text-slate-400 hover:text-blue-400 font-medium transition-colors text-sm">
                    Giới thiệu
                </a>
                <a href="{{ route('pricing') }}"
                   class="text-slate-400 hover:text-blue-400 font-medium transition-colors text-sm">
                    Bảng giá
                </a>
            </div>
 
            {{-- CTA Buttons --}}
            <div class="hidden md:flex items-center gap-3">
                <a href="{{ route('login') }}"
                   class="text-slate-300 hover:text-white font-semibold text-sm transition-colors px-3 py-2">
                    Đăng nhập
                </a>
                <a href="{{ route('register') }}"
                   class="bg-blue-600 hover:bg-blue-500 text-white font-bold text-sm px-5 py-2.5 rounded-xl transition-all duration-200 shadow-lg shadow-blue-500/20 hover:shadow-blue-500/40">
                    Bắt đầu miễn phí 🚀
                </a>
            </div>
 
            {{-- Mobile burger --}}
            <button @click="mobileOpen = !mobileOpen"
                    class="md:hidden p-2 text-slate-400 hover:text-blue-400 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="mobileOpen" stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </nav>
 
        {{-- Mobile menu --}}
        <div x-show="mobileOpen" x-cloak
             class="md:hidden bg-slate-900 border-t border-slate-800 px-6 py-4 space-y-3">
            <a href="#features" class="block text-slate-400 hover:text-blue-400 font-medium py-1">Tính năng</a>
            <a href="{{ route('about') }}" class="block text-slate-400 hover:text-blue-400 font-medium py-1">Giới thiệu</a>
            <a href="{{ route('pricing') }}" class="block text-slate-400 hover:text-blue-400 font-medium py-1">Bảng giá</a>
            <hr class="border-slate-800">
            <a href="{{ route('login') }}" class="block text-blue-400 font-semibold py-1">Đăng nhập</a>
            <a href="{{ route('register') }}"
               class="block bg-blue-600 text-white text-center font-bold py-2.5 rounded-xl mt-2">
                Bắt đầu miễn phí 🚀
            </a>
        </div>
    </header>
 
    {{-- ── NỘI DUNG TRANG ───────────────────────────────────────────── --}}
    <main>
        @yield('content')
    </main>
 
    {{-- ── FOOTER ───────────────────────────────────────────────────── --}}
    <footer class="bg-slate-950 border-t border-slate-800/50 py-16">
        <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-12">
            <div>
                <div class="flex items-center gap-2.5 mb-4">
                    <div class="w-8 h-8 bg-gradient-to-br from-slate-600 to-slate-700 rounded-lg flex items-center justify-center">
                        <span class="text-white font-black text-sm leading-none">E</span>
                    </div>
                    <span class="font-black text-white italic uppercase text-base">Elite App</span>
                </div>
                <p class="text-slate-500 text-sm leading-relaxed">
                    Nền tảng học ngôn ngữ thông minh với AI.<br>
                    Học là mê! ✨
                </p>
            </div>
            <div>
                <h4 class="font-bold text-slate-300 mb-4 text-sm uppercase tracking-wide">Sản phẩm</h4>
                <ul class="space-y-2.5 text-sm text-slate-500">
                    <li><a href="#" class="hover:text-blue-400 transition-colors">Tiếng Anh</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition-colors">Tiếng Trung</a></li>
                    <li><a href="{{ route('pricing') }}" class="hover:text-blue-400 transition-colors">Bảng giá</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-slate-300 mb-4 text-sm uppercase tracking-wide">Công ty</h4>
                <ul class="space-y-2.5 text-sm text-slate-500">
                    <li><a href="{{ route('about') }}" class="hover:text-blue-400 transition-colors">Giới thiệu</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition-colors">Liên hệ</a></li>
                </ul>
            </div>
        </div>
        <div class="max-w-6xl mx-auto px-6 pt-8 mt-8 border-t border-slate-800/50 text-center text-xs text-slate-600">
            © {{ date('Y') }} Elite App. All rights reserved.
        </div>
    </footer>
 
    @stack('scripts')
</body>
</html>