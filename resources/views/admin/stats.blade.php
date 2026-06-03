@extends('layouts.admin')

@section('title', 'Thống kê — Admin')
@section('page-title', 'Thống kê')

@section('content')

{{-- Overview --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="admin-card p-5">
        <p class="text-xs text-slate-400 font-medium uppercase tracking-wide mb-1">Tổng người dùng</p>
        <p class="admin-stat-value">{{ number_format($overviewStats['total_users']) }}</p>
        <p class="text-xs text-slate-500 mt-1">Tăng {{ $overviewStats['new_users_month'] }} trong tháng</p>
    </div>
    <div class="admin-card p-5">
        <p class="text-xs text-slate-400 font-medium uppercase tracking-wide mb-1">Bài tập Anh</p>
        <p class="admin-stat-value">{{ number_format($exerciseStats['english_sessions']) }}</p>
        <p class="text-xs text-slate-500 mt-1">{{ $exerciseStats['english_today'] }} hôm nay</p>
    </div>
    <div class="admin-card p-5">
        <p class="text-xs text-slate-400 font-medium uppercase tracking-wide mb-1">Bài tập Trung</p>
        <p class="admin-stat-value">{{ number_format($exerciseStats['chinese_sessions']) }}</p>
        <p class="text-xs text-slate-500 mt-1">{{ $exerciseStats['chinese_today'] }} hôm nay</p>
    </div>
    <div class="admin-card p-5">
        <p class="text-xs text-slate-400 font-medium uppercase tracking-wide mb-1">Luyện viết</p>
        <p class="admin-stat-value">{{ number_format($writingStats['total_sessions']) }}</p>
        <p class="text-xs text-slate-500 mt-1">{{ $writingStats['completed_sessions'] }} hoàn thành</p>
    </div>
</div>

{{-- Growth Data --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <div class="admin-card p-5">
        <h3 class="font-bold text-slate-200 text-sm mb-4 uppercase tracking-wide">📈 Tăng trưởng người dùng (30 ngày)</h3>
        <div class="space-y-1">
            @php $maxCount = max(array_column($growthData, 'count')); @endphp
            @foreach($growthData as $point)
                <div class="flex items-center gap-3 text-xs">
                    <span class="text-slate-400 w-24 flex-shrink-0">{{ \Carbon\Carbon::parse($point['date'])->format('d/m') }}</span>
                    <div class="flex-1 bg-slate-800 rounded-full h-4 overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full transition-all duration-500"
                             style="width: {{ $maxCount > 0 ? ($point['count'] / $maxCount) * 100 : 0 }}%">
                        </div>
                    </div>
                    <span class="text-slate-300 font-semibold w-8 text-right">{{ $point['count'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
    <div class="admin-card p-5">
        <h3 class="font-bold text-slate-200 text-sm mb-4 uppercase tracking-wide">📚 Từ vựng</h3>
        <div class="space-y-4">
            <div class="flex items-center justify-between p-3 bg-slate-800/50 rounded-xl">
                <div>
                    <p class="text-sm font-medium text-slate-200">Tiếng Anh</p>
                    <p class="text-xs text-slate-400">Tổng số từ</p>
                </div>
                <span class="text-2xl font-black text-blue-400">{{ number_format($vocabStats['english_words']) }}</span>
            </div>
            <div class="flex items-center justify-between p-3 bg-slate-800/50 rounded-xl">
                <div>
                    <p class="text-sm font-medium text-slate-200">Tiếng Trung</p>
                    <p class="text-xs text-slate-400">Tổng số từ</p>
                </div>
                <span class="text-2xl font-black text-red-400">{{ number_format($vocabStats['chinese_words']) }}</span>
            </div>
            <div class="flex items-center justify-between p-3 bg-slate-800/50 rounded-xl">
                <div>
                    <p class="text-sm font-medium text-slate-200">Bài nghe</p>
                    <p class="text-xs text-slate-400">Tổng số bài</p>
                </div>
                <span class="text-2xl font-black text-amber-400">{{ number_format($vocabStats['total_listening']) }}</span>
            </div>
        </div>
    </div>
</div>

<div class="admin-card p-5">
    <h3 class="font-bold text-slate-200 text-sm mb-4 uppercase tracking-wide">Phân bố người dùng</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-slate-800/30 rounded-xl p-4 text-center">
            <p class="text-xs text-slate-400 uppercase mb-1">Admin</p>
            <p class="text-3xl font-black text-blue-400">{{ $overviewStats['admin_count'] }}</p>
        </div>
        <div class="bg-slate-800/30 rounded-xl p-4 text-center">
            <p class="text-xs text-slate-400 uppercase mb-1">Teacher</p>
            <p class="text-3xl font-black text-amber-400">{{ $overviewStats['teacher_count'] }}</p>
        </div>
        <div class="bg-slate-800/30 rounded-xl p-4 text-center">
            <p class="text-xs text-slate-400 uppercase mb-1">Student</p>
            <p class="text-3xl font-black text-emerald-400">{{ $overviewStats['student_count'] }}</p>
        </div>
    </div>
</div>

@endsection