@extends('layouts.admin')

@section('title', 'Dashboard — Admin')
@section('page-title', 'Dashboard')

@section('content')

{{-- Overview Stats --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="admin-card p-5">
        <p class="text-xs text-slate-400 font-medium uppercase tracking-wide mb-1">Tổng người dùng</p>
        <p class="admin-stat-value">{{ number_format($stats['total_users']) }}</p>
        <p class="text-xs text-slate-500 mt-1">Tất cả tài khoản</p>
    </div>
    <div class="admin-card p-5">
        <p class="text-xs text-slate-400 font-medium uppercase tracking-wide mb-1">Mới hôm nay</p>
        <p class="text-3xl font-black text-emerald-400">{{ number_format($stats['new_users_today']) }}</p>
        <p class="text-xs text-slate-500 mt-1">Đăng ký trong ngày</p>
    </div>
    <div class="admin-card p-5">
        <p class="text-xs text-slate-400 font-medium uppercase tracking-wide mb-1">Học sinh</p>
        <p class="text-3xl font-black text-blue-400">{{ number_format($stats['student_count']) }}</p>
        <p class="text-xs text-slate-500 mt-1">Tài khoản student</p>
    </div>
    <div class="admin-card p-5">
        <p class="text-xs text-slate-400 font-medium uppercase tracking-wide mb-1">Giáo viên</p>
        <p class="text-3xl font-black text-amber-400">{{ number_format($stats['teacher_count']) }}</p>
        <p class="text-xs text-slate-500 mt-1">Tài khoản teacher</p>
    </div>
</div>

{{-- Module Stats --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
    <div class="admin-card p-5">
        <p class="text-xs text-slate-400 font-medium uppercase tracking-wide mb-3">📝 Bài tập</p>
        <div class="space-y-2">
            <div class="flex justify-between text-sm">
                <span class="text-slate-400">Tiếng Anh</span>
                <span class="text-white font-bold">{{ number_format($exerciseStats['english_sessions']) }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-slate-400">Tiếng Trung</span>
                <span class="text-white font-bold">{{ number_format($exerciseStats['chinese_sessions']) }}</span>
            </div>
            <div class="flex justify-between text-sm pt-2 border-t border-slate-700/50">
                <span class="text-slate-400">Hôm nay</span>
                <span class="text-emerald-400 font-bold">{{ $exerciseStats['english_today'] + $exerciseStats['chinese_today'] }}</span>
            </div>
        </div>
    </div>
    <div class="admin-card p-5">
        <p class="text-xs text-slate-400 font-medium uppercase tracking-wide mb-3">✍️ Luyện viết</p>
        <div class="space-y-2">
            <div class="flex justify-between text-sm">
                <span class="text-slate-400">Tổng số</span>
                <span class="text-white font-bold">{{ number_format($writingStats['total_sessions']) }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-slate-400">Đã hoàn thành</span>
                <span class="text-green-400 font-bold">{{ number_format($writingStats['completed_sessions']) }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-slate-400">Đang làm</span>
                <span class="text-amber-400 font-bold">{{ number_format($writingStats['active_sessions']) }}</span>
            </div>
        </div>
    </div>
    <div class="admin-card p-5">
        <p class="text-xs text-slate-400 font-medium uppercase tracking-wide mb-3">📚 Từ vựng</p>
        <div class="space-y-2">
            <div class="flex justify-between text-sm">
                <span class="text-slate-400">Tiếng Anh</span>
                <span class="text-white font-bold">{{ number_format($vocabStats['english_words']) }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-slate-400">Tiếng Trung</span>
                <span class="text-white font-bold">{{ number_format($vocabStats['chinese_words']) }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-slate-400">Bài nghe</span>
                <span class="text-white font-bold">{{ number_format($vocabStats['total_listening']) }}</span>
            </div>
        </div>
    </div>
</div>

{{-- Quick Access + Recent Activities --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Quick Access --}}
    <div class="lg:col-span-1 admin-card p-5">
        <h3 class="font-bold text-slate-200 text-sm mb-4 uppercase tracking-wide">Truy cập nhanh</h3>
        <div class="space-y-3">
            <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-blue-500/5 text-blue-400 hover:bg-blue-500/10 transition-colors text-sm font-medium border border-blue-500/10">
                <span class="text-lg">👥</span>
                <span>Quản lý người dùng</span>
            </a>
            <a href="{{ route('admin.stats') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-emerald-500/5 text-emerald-400 hover:bg-emerald-500/10 transition-colors text-sm font-medium border border-emerald-500/10">
                <span class="text-lg">📈</span>
                <span>Xem thống kê</span>
            </a>
            <a href="{{ route('admin.content.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-amber-500/5 text-amber-400 hover:bg-amber-500/10 transition-colors text-sm font-medium border border-amber-500/10">
                <span class="text-lg">📚</span>
                <span>Quản lý nội dung</span>
            </a>
        </div>
    </div>

    {{-- Recent Activities --}}
    <div class="lg:col-span-2 admin-card p-5">
        <h3 class="font-bold text-slate-200 text-sm mb-4 uppercase tracking-wide">Hoạt động gần đây</h3>
        @if(count($recentActivities) > 0)
            <div class="divide-y divide-slate-700/40">
                @foreach($recentActivities as $activity)
                    <div class="admin-activity-item flex items-start gap-3 py-3">
                        @if($activity['type'] === 'user_registered')
                            <span class="text-lg flex-shrink-0 mt-0.5">🎉</span>
                            <div class="min-w-0">
                                <p class="text-sm text-slate-200">
                                    <span class="font-semibold">{{ $activity['user_name'] }}</span>
                                    <span class="text-slate-400"> đã đăng ký</span>
                                </p>
                                <p class="text-xs text-slate-500">{{ $activity['user_email'] }}</p>
                            </div>
                        @elseif($activity['type'] === 'exercise_completed')
                            <span class="text-lg flex-shrink-0 mt-0.5">✅</span>
                            <div class="min-w-0">
                                <p class="text-sm text-slate-200">
                                    <span class="font-semibold">{{ $activity['user_name'] }}</span>
                                    <span class="text-slate-400"> hoàn thành bài tập </span>
                                    <span class="font-medium text-blue-400">{{ $activity['module'] }}</span>
                                </p>
                                <p class="text-xs text-slate-500">
                                    Điểm: {{ $activity['score'] }}/{{ $activity['total'] }}
                                </p>
                            </div>
                        @endif
                        <span class="text-xs text-slate-500 ml-auto flex-shrink-0">
                            {{ \Carbon\Carbon::parse($activity['created_at'])->diffForHumans() }}
                        </span>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-slate-500 text-center py-6">Chưa có hoạt động nào.</p>
        @endif
    </div>
</div>

@endsection