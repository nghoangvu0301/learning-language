<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Đăng nhập') — Elite App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: rgba(15, 23, 42, 0.5); }
        ::-webkit-scrollbar-thumb { background: #475569; border-radius: 10px; }
    </style>
</head>
<body class="min-h-screen bg-slate-950 flex items-center justify-center p-4">

    <div class="w-full max-w-md">

        {{-- Logo --}}
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3 group">
                <div class="w-12 h-12 bg-gradient-to-br from-slate-700 to-slate-800 rounded-2xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-shadow">
                    <span class="text-white font-black text-2xl leading-none">E</span>
                </div>
                <span class="text-3xl font-black text-white italic uppercase tracking-tight group-hover:text-slate-300 transition-colors">
                    Elite App
                </span>
            </a>
            <p class="text-slate-500 text-sm mt-2">Học là mê! ✨</p>
        </div>

        {{-- Card --}}
        <div class="bg-slate-900 rounded-2xl shadow-[0_15px_30px_rgba(0,0,0,0.55)] border border-slate-800 p-8">
            @yield('content')
        </div>

        {{-- Back to home --}}
        <p class="text-center mt-6 text-sm text-slate-500">
            <a href="{{ route('home') }}" class="hover:text-slate-300 transition-colors">
                ← Về trang chủ
            </a>
        </p>

    </div>

    @stack('scripts')
</body>
</html>