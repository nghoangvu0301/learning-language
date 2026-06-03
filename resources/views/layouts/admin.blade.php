<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') — Elite App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/js/app.js', 'resources/css/admin.css'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
    @stack('head')
</head>
<body class="min-h-screen flex bg-slate-950"
      x-data="{
          sidebarOpen: window.innerWidth > 768,
      }">

    {{-- OVERLAY (mobile) --}}
    <div x-show="!sidebarOpen && window.innerWidth < 768"
         x-transition.opacity
         class="fixed inset-0 bg-black/50 z-30 md:hidden"
         @click="sidebarOpen = false">
    </div>

    {{-- SIDEBAR --}}
    <aside class="admin-sidebar w-64 flex-shrink-0 flex flex-col min-h-screen fixed md:relative z-40 transition-transform duration-300"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'">

        {{-- Logo --}}
        <div class="h-16 flex items-center px-6 border-b border-slate-800/50">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <div class="w-9 h-9 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center shadow-lg">
                    <span class="text-white font-black text-lg">A</span>
                </div>
                <div>
                    <p class="font-black text-sm admin-logo-text">EliteApp</p>
                    <p class="text-slate-500 text-[10px] font-medium">Admin Panel</p>
                </div>
            </a>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 px-3 py-6 space-y-1 overflow-y-auto admin-scrollbar">
            @php
                $adminNav = [
                    ['route' => 'admin.dashboard', 'icon' => '📊', 'label' => 'Dashboard'],
                    ['route' => 'admin.users.index', 'icon' => '👥', 'label' => 'Người dùng'],
                    ['route' => 'admin.roles.index', 'icon' => '🔑', 'label' => 'Phân quyền'],
                    ['route' => 'admin.content.index', 'icon' => '📚', 'label' => 'Nội dung'],
                    ['route' => 'admin.stats', 'icon' => '📈', 'label' => 'Thống kê'],
                ];
            @endphp

            @foreach($adminNav as $item)
                <a href="{{ route($item['route']) }}"
                   class="admin-nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium"
                   :class="{ 'active': '{{ request()->routeIs($item['route']) }}' === '1' || '{{ request()->routeIs($item['route'] . '*') }}' === '1' }">
                    <span>{{ $item['icon'] }}</span>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach

            <div class="pt-4 border-t border-slate-800/50 mt-4">
                <a href="{{ route('app.english') }}"
                   class="admin-nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium">
                    <span>↩️</span> Về User App
                </a>
            </div>
        </nav>

        {{-- Admin info --}}
        @php
            $adminName = Auth::check() ? Auth::user()->name : 'Admin';
            $adminInitial = strtoupper(substr($adminName, 0, 1));
        @endphp
        <div class="px-3 py-4 border-t border-slate-800/50">
            <div class="flex items-center gap-3 px-2">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-500 to-indigo-500 flex items-center justify-center text-white font-bold text-sm flex-shrink-0 shadow-md">
                    {{ $adminInitial }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="font-semibold text-slate-200 text-sm truncate">{{ $adminName }}</p>
                    <p class="text-[10px] text-blue-400 font-medium uppercase tracking-wider">Administrator</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-3 px-2">
                @csrf
                <button type="submit" class="w-full text-left text-xs text-slate-500 hover:text-red-400 transition-colors py-1.5 px-2 rounded-lg hover:bg-red-500/5">
                    🚪 Đăng xuất
                </button>
            </form>
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <div class="flex-1 flex flex-col min-h-screen min-w-0">

        {{-- Topbar --}}
        <header class="h-16 bg-slate-900/80 backdrop-blur-xl border-b border-slate-800/50 flex items-center justify-between px-4 md:px-8 flex-shrink-0">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = !sidebarOpen" class="md:hidden text-slate-400 hover:text-white p-2 rounded-lg hover:bg-slate-800">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h1 class="text-lg font-bold text-slate-100">@yield('page-title', 'Dashboard')</h1>
            </div>
            <div class="flex items-center gap-3">
                @if(session('success'))
                    <span class="text-sm text-emerald-400 bg-emerald-500/10 px-3 py-1 rounded-full border border-emerald-500/20">✅ {{ session('success') }}</span>
                @endif
                @if(session('error'))
                    <span class="text-sm text-red-400 bg-red-500/10 px-3 py-1 rounded-full border border-red-500/20">❌ {{ session('error') }}</span>
                @endif
            </div>
        </header>

        {{-- Content --}}
        <main class="flex-1 p-4 md:p-8 overflow-y-auto admin-scrollbar">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
