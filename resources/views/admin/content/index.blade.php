@extends('layouts.admin')

@section('title', 'Quản lý nội dung — Admin')
@section('page-title', 'Quản lý nội dung')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="admin-card p-5">
        <p class="text-xs text-slate-400 font-medium uppercase tracking-wide mb-1">📖 Từ vựng Anh</p>
        <p class="admin-stat-value">{{ number_format($englishWords ?? 0) }}</p>
        <p class="text-xs text-slate-500 mt-1">Tổng số từ</p>
    </div>
    <div class="admin-card p-5">
        <p class="text-xs text-slate-400 font-medium uppercase tracking-wide mb-1">🀄 Từ vựng Trung</p>
        <p class="admin-stat-value">{{ number_format($chineseWords ?? 0) }}</p>
        <p class="text-xs text-slate-500 mt-1">Tổng số từ</p>
    </div>
    <div class="admin-card p-5">
        <p class="text-xs text-slate-400 font-medium uppercase tracking-wide mb-1">🔊 Bài nghe</p>
        <p class="admin-stat-value">{{ number_format($listeningLessons ?? 0) }}</p>
        <p class="text-xs text-slate-500 mt-1">Tổng số bài</p>
    </div>
    <div class="admin-card p-5">
        <p class="text-xs text-slate-400 font-medium uppercase tracking-wide mb-1">📝 Bài tập</p>
        <p class="text-3xl font-black text-blue-400">{{ number_format(($totalEnglishExercises ?? 0) + ($totalChineseExercises ?? 0)) }}</p>
        <p class="text-xs text-slate-500 mt-1">Anh: {{ $totalEnglishExercises ?? 0 }} | Trung: {{ $totalChineseExercises ?? 0 }}</p>
    </div>
</div>

<div class="admin-card p-6">
    <h3 class="font-bold text-slate-200 mb-4">Quản lý nội dung chi tiết</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('app.english') }}" class="flex items-center gap-3 px-4 py-4 rounded-xl bg-blue-500/5 text-blue-400 hover:bg-blue-500/10 transition-colors border border-blue-500/10">
            <span class="text-2xl">🇺🇸</span>
            <div>
                <p class="font-semibold text-sm">Module Tiếng Anh</p>
                <p class="text-xs text-slate-500">Quản lý từ vựng, bài tập</p>
            </div>
        </a>
        <a href="{{ route('app.chinese') }}" class="flex items-center gap-3 px-4 py-4 rounded-xl bg-red-500/5 text-red-400 hover:bg-red-500/10 transition-colors border border-red-500/10">
            <span class="text-2xl">🇨🇳</span>
            <div>
                <p class="font-semibold text-sm">Module Tiếng Trung</p>
                <p class="text-xs text-slate-500">Quản lý từ vựng, bài tập</p>
            </div>
        </a>
        <a href="{{ route('admin.stats') }}" class="flex items-center gap-3 px-4 py-4 rounded-xl bg-emerald-500/5 text-emerald-400 hover:bg-emerald-500/10 transition-colors border border-emerald-500/10">
            <span class="text-2xl">📊</span>
            <div>
                <p class="font-semibold text-sm">Thống kê chi tiết</p>
                <p class="text-xs text-slate-500">Xem biểu đồ tăng trưởng</p>
            </div>
        </a>
    </div>
</div>

@endsection
