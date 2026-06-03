@extends('layouts.public')

@section('title', 'Elite App — Học ngôn ngữ thông minh')

@section('content')

{{-- ════ HERO ════ --}}
<section class="relative overflow-hidden bg-slate-950 pt-20 pb-28">

    <div class="absolute top-0 right-0 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl opacity-40 -translate-y-1/2 translate-x-1/3"></div>
    <div class="absolute bottom-0 left-0 w-80 h-80 bg-indigo-500/10 rounded-full blur-3xl opacity-30 translate-y-1/2 -translate-x-1/4"></div>

    <div class="relative max-w-5xl mx-auto px-6 text-center">

        <div class="inline-flex items-center gap-2 bg-blue-500/10 text-blue-400 px-4 py-1.5 rounded-full text-sm font-semibold mb-6 border border-blue-500/20">
            <span>✨</span> Nền tảng học ngôn ngữ với AI
        </div>

        <h1 class="text-5xl md:text-6xl font-black text-white leading-tight mb-6">
            Học từ vựng <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-400">thông minh</span><br>
            với trí tuệ nhân tạo 🚀
        </h1>

        <p class="text-xl text-slate-400 max-w-2xl mx-auto mb-10 leading-relaxed">
            Thêm từ vựng bằng AI, luyện bài tập tự động, theo dõi tiến trình.<br>
            Học tiếng Anh chưa bao giờ vui đến vậy!
        </p>

        {{-- CTA Buttons --}}
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
            <a href="{{ route('register') }}"
               class="bg-blue-600 hover:bg-blue-500 text-white font-black text-lg px-10 py-4 rounded-2xl shadow-lg shadow-blue-500/20 hover:shadow-blue-500/40 transition-all duration-200 transform hover:-translate-y-0.5">
                🚀 Bắt đầu miễn phí
            </a>
            <a href="{{ route('login') }}"
               class="bg-slate-800/80 hover:bg-slate-700 text-blue-400 font-bold text-lg px-10 py-4 rounded-2xl border border-slate-600/50 hover:border-blue-500/50 transition-all duration-200">
                Đăng nhập →
            </a>
        </div>

        {{-- Stats --}}
        <div class="mt-16 grid grid-cols-3 gap-8 max-w-md mx-auto">
            <div class="bg-slate-900/60 rounded-2xl p-5 border border-slate-800/50">
                <p class="text-3xl font-black text-blue-400">AI</p>
                <p class="text-sm text-slate-500 mt-1">Trích xuất từ vựng</p>
            </div>
            <div class="bg-slate-900/60 rounded-2xl p-5 border border-slate-800/50">
                <p class="text-3xl font-black text-blue-400">20+</p>
                <p class="text-sm text-slate-500 mt-1">Câu bài tập / lần</p>
            </div>
            <div class="bg-slate-900/60 rounded-2xl p-5 border border-slate-800/50">
                <p class="text-3xl font-black text-blue-400">2</p>
                <p class="text-sm text-slate-500 mt-1">Ngôn ngữ</p>
            </div>
        </div>
    </div>
</section>

{{-- ════ FEATURES ════ --}}
<section id="features" class="py-24 bg-slate-950">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-black text-white mb-4">Tính năng nổi bật</h2>
            <p class="text-slate-400 text-lg">Mọi thứ bạn cần để học hiệu quả</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @php
            $features = [
                ['icon' => '🤖', 'title' => 'AI Trích xuất',
                 'desc' => 'Chụp ảnh hoặc dán văn bản — AI tự động nhận diện và lưu từ vựng kèm nghĩa.'],
                ['icon' => '📖', 'title' => 'Quản lý từ vựng',
                 'desc' => 'Thêm, sửa, xóa từ vựng. Xem phát âm, tra từ điển chuyên sâu chỉ 1 click.'],
                ['icon' => '📝', 'title' => 'Bài tập thông minh',
                 'desc' => '20 câu hỏi tự động từ kho từ vựng của bạn. Chấm điểm, lưu lịch sử.'],
                ['icon' => '🎧', 'title' => 'Luyện nghe',
                 'desc' => 'Đọc bài, bôi đen từ mới, lưu nghĩa ngay trong văn bản.'],
                ['image' => 'pictures/luyện viết.png', 'title' => 'Luyện viết',
                 'desc' => 'Tạo và luyện viết với câu hỏi điền từ, kiểm tra kết quả nhanh chóng.'],
                ['icon' => '📊', 'title' => 'Theo dõi tiến trình',
                 'desc' => 'Xem lịch sử bài tập, điểm số, từ vựng đã học qua từng ngày.'],
                ['icon' => '🌏', 'title' => 'Đa ngôn ngữ',
                 'desc' => 'Tiếng Anh và tiếng Trung đã sẵn sàng — học cả hai trên một nền tảng!'],
            ];
            @endphp

            @foreach($features as $f)
            <div class="group bg-slate-900/60 border border-slate-800/50 hover:border-blue-500/30 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:shadow-blue-500/5 hover:-translate-y-1">
                @if(isset($f['image']))
                    <img src="{{ asset($f['image']) }}" alt="{{ $f['title'] }}" class="h-20 w-full object-contain mb-4 rounded-xl" />
                @else
                    <div class="text-4xl mb-4">{{ $f['icon'] }}</div>
                @endif
                <h3 class="text-lg font-black text-white mb-2">{{ $f['title'] }}</h3>
                <p class="text-slate-500 leading-relaxed text-sm">{{ $f['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ════ LANGUAGE SECTION ════ --}}
<section class="py-24 bg-slate-950">
    <div class="max-w-4xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-black text-white mb-4">Chọn ngôn ngữ của bạn</h2>
            <p class="text-slate-400 text-lg">Bắt đầu với một ngôn ngữ, mở rộng khi sẵn sàng</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            {{-- English --}}
            <div class="bg-slate-900/80 rounded-2xl p-8 border-2 border-blue-500/30 hover:border-blue-400 shadow-lg hover:shadow-blue-500/10 transition-all duration-300 relative overflow-hidden">
                <div class="absolute top-4 right-4 bg-blue-500/20 text-blue-400 text-xs font-bold px-3 py-1 rounded-full border border-blue-500/30">
                    ✅ Có sẵn
                </div>
                <div class="text-5xl mb-4">🇺🇸</div>
                <h3 class="text-2xl font-black text-white mb-3">Tiếng Anh</h3>
                <ul class="space-y-2 text-sm text-slate-400 mb-6">
                    <li>✓ Từ vựng + AI trích xuất</li>
                    <li>✓ Bài tập 20 câu tự động</li>
                    <li>✓ Luyện nghe & đọc</li>
                    <li>✓ Tra từ điển chuyên sâu</li>
                </ul>
                <a href="{{ route('register') }}"
                   class="block text-center bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 rounded-xl transition-colors shadow-lg shadow-blue-500/20">
                    Học ngay →
                </a>
            </div>

            {{-- Chinese --}}
            <div class="bg-slate-900/80 rounded-2xl p-8 border-2 border-emerald-500/30 hover:border-emerald-400 shadow-lg hover:shadow-emerald-500/10 transition-all duration-300 relative overflow-hidden">
                <div class="absolute top-4 right-4 bg-emerald-500/20 text-emerald-400 text-xs font-bold px-3 py-1 rounded-full border border-emerald-500/30">
                    ✅ Có sẵn
                </div>
                <div class="text-5xl mb-4">🇨🇳</div>
                <h3 class="text-2xl font-black text-white mb-3">Tiếng Trung</h3>
                <ul class="space-y-2 text-sm text-slate-400 mb-6">
                    <li>✓ Từ vựng + Pinyin</li>
                    <li>✓ Bài tập nhận dạng chữ</li>
                    <li>✓ Luyện nghe giọng nói</li>
                    <li>✓ Từ điển Hán-Việt</li>
                </ul>
                <a href="{{ route('register') }}"
                   class="block text-center bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-3 rounded-xl transition-colors shadow-lg shadow-emerald-500/20">
                    Học ngay →
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ════ CTA BOTTOM ════ --}}
<section class="py-24 bg-slate-950 text-center">
    <div class="max-w-2xl mx-auto px-6">
        <div class="text-6xl mb-6">🚀</div>
        <h2 class="text-4xl font-black text-white mb-4">
            Bắt đầu học ngay hôm nay!
        </h2>
        <p class="text-slate-400 text-lg mb-10">
            Miễn phí hoàn toàn. Không cần thẻ tín dụng.
        </p>
        <a href="{{ route('register') }}"
           class="inline-block bg-blue-600 hover:bg-blue-500 text-white font-black text-xl px-12 py-5 rounded-2xl shadow-lg shadow-blue-500/20 hover:shadow-blue-500/40 transition-all duration-200 transform hover:-translate-y-1">
            🚀 Đăng ký miễn phí
        </a>
    </div>
</section>

@endsection