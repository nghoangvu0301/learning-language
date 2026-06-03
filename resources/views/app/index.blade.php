@extends('layouts.app')
 
@section('title', 'Chọn ngôn ngữ — Elite App')
 
@section('content')
 
<div class="min-h-full flex flex-col items-center justify-center p-12">
 
    <div class="text-center mb-12">
        <div class="text-6xl mb-4 animate-pulse">🚀</div>
        <h1 class="text-4xl font-black text-white mb-2">
            Xin chào, {{ auth()->user()->name }}!
        </h1>
        <p class="text-slate-400 text-lg">Hôm nay bạn muốn học ngôn ngữ nào?</p>
    </div>
 
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-2xl w-full">

        {{-- Tiếng Anh --}}
        <a href="{{ route('app.english') }}"
           class="group bg-slate-900/80 border-2 border-blue-500/40 hover:border-blue-400 p-10 rounded-3xl shadow-lg hover:shadow-[0_0_40px_rgba(59,130,246,0.15)] transition-all duration-300 flex flex-col items-center hover:-translate-y-1 backdrop-blur-sm">
            <span class="text-7xl mb-5 group-hover:scale-110 transition-transform duration-300">🇺🇸</span>
            <span class="text-2xl font-black text-blue-400 uppercase mb-2">Tiếng Anh</span>
            <span class="text-sm text-slate-500 text-center">Từ vựng · Bài tập · Luyện nghe · AI</span>
            <span class="mt-4 bg-blue-500/20 text-blue-400 text-xs font-bold px-4 py-1.5 rounded-full border border-blue-500/30">
                ✅ Có sẵn
            </span>
        </a>
 
        {{-- Tiếng Trung --}}
        <a href="{{ route('app.chinese') }}"
           class="group bg-slate-900/80 border-2 border-emerald-500/40 hover:border-emerald-400 p-10 rounded-3xl shadow-lg hover:shadow-[0_0_40px_rgba(52,211,153,0.15)] transition-all duration-300 flex flex-col items-center hover:-translate-y-1 backdrop-blur-sm">
            <span class="text-7xl mb-5 group-hover:scale-110 transition-transform duration-300">🇨🇳</span>
            <span class="text-2xl font-black text-emerald-400 uppercase mb-2">Tiếng Trung</span>
            <span class="text-sm text-slate-500 text-center">Pinyin · Nhận dạng chữ · Từ điển Hán-Việt</span>
            <span class="mt-4 bg-emerald-500/20 text-emerald-400 text-xs font-bold px-4 py-1.5 rounded-full border border-emerald-500/30">
                ✅ Có sẵn
            </span>
        </a>
    </div>
 
    <p class="mt-12 text-slate-600 text-sm italic">Học là mê! ✨</p>
</div>
 
@endsection