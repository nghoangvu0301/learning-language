<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Elite App')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: #020617 !important;
        }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: rgba(15, 23, 42, 0.5); }
        ::-webkit-scrollbar-thumb { background: #475569; border-radius: 10px; }
        .sidebar-link { transition: all 0.2s ease; }
        .sidebar-link:hover { background: rgba(255,255,255,0.03); transform: translateX(4px); }
        .sidebar-link.active { background: rgba(71, 85, 105, 0.35); border-left: 3px solid #64748b; color: white; }
    </style>
    @stack('head')
</head>
<body class="flex flex-col h-screen overflow-hidden text-gray-800"
      x-data="{ 
          activeLanguage: '{{ request()->routeIs('app.english') ? 'english' : (request()->routeIs('app.chinese') ? 'chinese' : 'english') }}',
          userMenu: false,
          userName: '{{ Auth::check() ? Auth::user()->name : 'Khách' }}',
          userEmail: '{{ Auth::check() ? Auth::user()->email : '' }}',
          userInitial: '{{ Auth::check() ? strtoupper(substr(Auth::user()->name, 0, 1)) : 'K' }}'
      }">

    <div class="flex flex-1 h-full overflow-hidden">
        
        {{-- ── SIDEBAR ───────────────────────────────────────────── --}}
        @if (request()->is('app/*'))
        <aside x-cloak class="w-72 bg-slate-950/95 backdrop-blur-xl flex flex-col flex-shrink-0 shadow-2xl z-40">
            
            {{-- Logo & Header Sidebar --}}
            <div class="p-5 border-b border-slate-700/50">
                <a href="{{ route('app.index') }}" class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-slate-700 to-slate-800 rounded-xl flex items-center justify-center shadow-lg">
                        <span class="text-white font-black text-2xl leading-none">E</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-lg font-black text-white tracking-tight">EliteApp</span>
                        <span class="text-xs text-slate-400 font-medium">Học ngôn ngữ dễ dàng</span>
                    </div>
                </a>
            </div>

            {{-- Language Switcher (trong sidebar) --}}
            <div class="p-4 border-b border-slate-700/50">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3 px-1">Ngôn ngữ học</p>
                <div class="flex gap-2">
                    <a href="{{ route('app.english') }}"
                       class="flex-1 flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl font-bold text-sm transition-all duration-200"
                       :class="activeLanguage === 'english' ? 'bg-gradient-to-r from-slate-700 to-slate-800 text-white shadow-lg' : 'bg-slate-900 text-slate-300 hover:bg-slate-800'">
                        <span>🇺🇸</span> Tiếng Anh
                    </a>
                    <a href="{{ route('app.chinese') }}"
                       class="flex-1 flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl font-bold text-sm transition-all duration-200"
                       :class="activeLanguage === 'chinese' ? 'bg-gradient-to-r from-slate-700 to-slate-800 text-white shadow-lg' : 'bg-slate-900 text-slate-300 hover:bg-slate-800'">
                        <span>🇨🇳</span> Tiếng Trung
                    </a>
                </div>
            </div>

            {{-- Menu chức năng --}}
            <nav class="flex-1 overflow-y-auto p-4 space-y-2">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3 px-1">Chức năng chính</p>
                
                @if (request()->routeIs('app.english'))
                    <a href="#" onclick="window.dispatchEvent(new CustomEvent('navigate-to', { detail: { step: 'options' } }))"
                       class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl text-slate-300 font-medium">
                        <span class="text-2xl">🏠</span>
                        <span>Tổng quan</span>
                    </a>
                    <a href="#" onclick="window.dispatchEvent(new CustomEvent('show-add-modal', {}))"
                       class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl text-slate-300 font-medium">
                        <span class="text-2xl">✨</span>
                        <span>Thêm từ mới</span>
                    </a>
                    <a href="#" onclick="window.dispatchEvent(new CustomEvent('navigate-to', { detail: { step: 'list' } }))"
                       class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl text-slate-300 font-medium">
                        <span class="text-2xl">📁</span>
                        <span>Quản lý từ vựng</span>
                    </a>
                    <a href="#" onclick="event.preventDefault(); window.dispatchEvent(new CustomEvent('start-fill-exercise', {}));"
                       class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl text-slate-300 font-medium">
                        <span class="text-2xl">✏️</span>
                        <span>Luyện điền từ</span>
                    </a>
                    <a href="#" onclick="event.preventDefault(); window.dispatchEvent(new CustomEvent('start-mcq-exercise', {}));"
                       class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl text-slate-300 font-medium">
                        <span class="text-2xl">📝</span>
                        <span>Trắc nghiệm</span>
                    </a>
                    <a href="#" onclick="event.preventDefault(); window.dispatchEvent(new CustomEvent('navigate-to', { detail: { step: 'listening' } }))"
                       class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl text-slate-300 font-medium">
                        <span class="text-2xl">🔊</span>
                        <span>Luyện nghe</span>
                    </a>
                    <a href="#" onclick="event.preventDefault(); window.dispatchEvent(new CustomEvent('navigate-to', { detail: { step: 'writing' } }))"
                       class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl text-slate-300 font-medium">
                        <span class="text-2xl">✍️</span>
                        <span>Luyện Viết</span>
                    </a>
                    <a href="#" onclick="window.dispatchEvent(new CustomEvent('show-ai-modal', {}))"
                       class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl text-slate-300 font-medium">
                        <span class="text-2xl">💡</span>
                        <span>Trợ lý AI</span>
                    </a>
                @elseif (request()->routeIs('app.chinese'))
                    <a href="#" onclick="window.dispatchEvent(new CustomEvent('navigate-to', { detail: { step: 'options' } }))"
                       class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl text-slate-300 font-medium">
                        <span class="text-2xl">🏠</span>
                        <span>Tổng quan</span>
                    </a>
                    <a href="#" onclick="window.dispatchEvent(new CustomEvent('show-add-modal', {}))"
                       class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl text-slate-300 font-medium">
                        <span class="text-2xl">✨</span>
                        <span>Thêm từ mới</span>
                    </a>
                    <a href="#" onclick="window.dispatchEvent(new CustomEvent('navigate-to', { detail: { step: 'list' } }))"
                       class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl text-slate-300 font-medium">
                        <span class="text-2xl">📁</span>
                        <span>Quản lý từ vựng</span>
                    </a>
                    <a href="#" onclick="window.dispatchEvent(new CustomEvent('start-chinese-fill-exercise', {}))"
                       class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl text-slate-300 font-medium">
                        <span class="text-2xl">✏️</span>
                        <span>Luyện điền từ</span>
                    </a>
                    <a href="#" onclick="window.dispatchEvent(new CustomEvent('start-chinese-mcq-exercise', {}))"
                       class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl text-slate-300 font-medium">
                        <span class="text-2xl">📝</span>
                        <span>Trắc nghiệm</span>
                    </a>
                    <a href="#" onclick="window.dispatchEvent(new CustomEvent('navigate-to', { detail: { step: 'listening' } }))"
                       class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl text-slate-300 font-medium">
                        <span class="text-2xl">🔊</span>
                        <span>Luyện nghe</span>
                    </a>
                    <a href="#" onclick="event.preventDefault(); window.dispatchEvent(new CustomEvent('navigate-to', { detail: { step: 'writing' } }))"
                       class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl text-slate-300 font-medium">
                        <span class="text-2xl">✍️</span>
                        <span>Luyện Viết</span>
                    </a>
                    <a href="#" onclick="window.dispatchEvent(new CustomEvent('show-ai-modal', {}))"
                       class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl text-slate-300 font-medium">
                        <span class="text-2xl">💡</span>
                        <span>Trợ lý AI</span>
                    </a>
                @endif
            </nav>

            {{-- Footer Sidebar -- 2 box riêng biệt: Admin (nếu có) + Tài khoản/Đăng xuất --}}
            
            {{-- Box 1: Admin Panel (chỉ hiển thị nếu role là admin) --}}
            @auth
                @can('view admin dashboard')
                <div class="p-4 border-t border-slate-800/50 bg-slate-900/50">
                    <div class="border border-blue-400/60 rounded-xl p-3 space-y-2">
                        <p class="text-xs font-semibold text-blue-300 uppercase tracking-wider">🔐 Admin Panel</p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-slate-400">Quản trị hệ thống</span>
                            <a href="{{ route('admin.dashboard') }}"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-blue-300 hover:text-white hover:bg-blue-500/20 transition-colors border border-blue-400/30 hover:border-blue-400">
                                ⚙️ Vào Admin
                            </a>
                        </div>
                    </div>
                </div>
                @endcan
            @endauth
            
            {{-- Box 2: User Info + Tài khoản & Đăng xuất --}}
            <div class="p-4 border-t border-slate-800/50 bg-slate-900/50">
                <div class="border border-blue-400/60 rounded-xl p-3 space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-100 to-indigo-100 flex items-center justify-center text-indigo-700 font-bold text-lg shadow-sm">
                            <span x-text="userInitial"></span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-bold text-white text-sm truncate" x-text="userName"></p>
                            <p class="text-xs text-slate-400 font-medium" x-text="'User: ' + userName"></p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('app.profile') }}"
                           class="flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl text-xs font-semibold text-slate-300 hover:bg-slate-700 transition-colors border border-slate-600/50 hover:border-slate-500">
                            <span>👤</span> Tài khoản
                        </a>
                        <button onclick="logout()"
                                class="flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl text-xs font-semibold text-red-400 hover:bg-red-500/20 transition-colors border border-red-500/30 hover:border-red-500">
                            <span>🚪</span> Đăng xuất
                        </button>
                    </div>
                </div>
            </div>
        </aside>
        @endif

        {{-- ── MAIN CONTENT AREA ───────────────────────────────────── --}}
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            
            {{-- Header (chỉ hiển thị khi không ở trang app) --}}
            @if (!request()->is('app/*'))
                @include('components.header')
            @endif

            {{-- Main Content --}}
            <main class="flex-1 w-full relative overflow-y-auto">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
    
<script>
    // ─── ĐĂNG XUẤT (dùng POST /logout → xoá Session) ─────────────────────
    if (!window.logout) {
        window.logout = function() {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("logout") }}';
            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '{{ csrf_token() }}';
            form.appendChild(csrf);
            document.body.appendChild(form);
            form.submit();
        };
    }

    // ─── ĐỒNG BỘ user info vào Alpine Store ──────────────────────────────
    document.addEventListener('alpine:init', () => {
        Alpine.store('app', {
            userName: '{{ Auth::check() ? Auth::user()->name : "Khách" }}',
            userInitial: '{{ Auth::check() ? strtoupper(substr(Auth::user()->name, 0, 1)) : "K" }}',
            lockScroll: false
        });
    });
</script>
</html>