<style>
    .exercise-options-header {
        background: #172030 !important;
        border-color: rgba(248, 113, 113, 0.6) !important;
        border-width: 1px !important;
        border-style: solid !important;
        border-radius: 1rem !important;
        box-shadow: none !important;
    }
    .exercise-options-body {
        background: #1e293b !important;
        border-color: rgba(248, 113, 113, 0.6) !important;
        border-width: 1px !important;
        border-style: solid !important;
        border-radius: 1.25rem !important;
        box-shadow: none !important;
    }
</style>
<div x-show="currentStep === 'exercise-finished'" x-transition x-cloak class="max-w-6xl mx-auto w-full mt-0.5 p-2 md:p-3 animate-fade-in-up">
    {{-- Header Box (giữ nguyên màu cũ) --}}
    <div class="mb-3 bg-gradient-to-br from-red-500 to-orange-500 p-10 relative overflow-hidden rounded-2xl text-center">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-48 h-48 bg-white rounded-full -translate-x-1/3 -translate-y-1/3"></div>
            <div class="absolute bottom-0 right-0 w-64 h-64 bg-white rounded-full translate-x-1/3 translate-y-1/3"></div>
        </div>
        <div class="relative z-10">
            <div class="text-7xl mb-4 drop-shadow">🎉</div>
            <h2 class="text-3xl font-black text-white tracking-tight drop-shadow">HOÀN THÀNH!</h2>
            <p class="text-red-100 font-medium mt-2">Xuất sắc! Bạn đã hoàn thành bài luyện tập tiếng Trung</p>
        </div>
    </div>

    {{-- Stats Box (số câu đúng và điểm) --}}
    <div class="exercise-options-body mb-3 p-4 md:p-5">
        <div class="grid grid-cols-2 gap-4 max-w-sm mx-auto">
            <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-5">
                <div class="text-3xl mb-2">✅</div>
                <div class="text-3xl font-black text-emerald-700" x-text="exerciseResult ? exerciseResult.correct_count : 0"></div>
                <div class="text-sm text-emerald-600 font-medium mt-1">Đúng / <span x-text="exerciseResult ? exerciseResult.total_questions : 0"></span></div>
            </div>
            <div class="bg-amber-50 border border-amber-100 rounded-2xl p-5">
                <div class="text-3xl mb-2">⭐</div>
                <div class="text-3xl font-black text-amber-700" x-text="exerciseResult ? exerciseResult.score_points : 0"></div>
                <div class="text-sm text-amber-600 font-medium mt-1">Điểm số</div>
            </div>
        </div>
    </div>

    {{-- Accuracy Box (tách riêng) --}}
    <div class="exercise-options-body mb-3 p-4 md:p-5" x-show="exerciseResult && exerciseResult.total_questions > 0">
        <div class="flex justify-between text-sm font-medium text-gray-400 mb-2">
            <span>Độ chính xác</span>
            <span class="font-bold text-gray-200" x-text="exerciseResult ? Math.round(exerciseResult.correct_count / exerciseResult.total_questions * 100) + '%' : '0%'"></span>
        </div>
        <div class="h-3 bg-gray-700 rounded-full overflow-hidden">
            <div class="h-full rounded-full transition-all duration-1000 ease-out"
                 style="background: linear-gradient(135deg, #f87171, #fb923c);"
                 :style="'width:' + (exerciseResult ? Math.round(exerciseResult.correct_count / exerciseResult.total_questions * 100) : 0) + '%'">
            </div>
        </div>
    </div>

    {{-- Từ vựng đã ôn Box --}}
    <div class="exercise-options-body mb-3 p-4 md:p-5">
        <div class="text-center text-sm text-gray-400">
            Đã ôn tập <span class="font-bold text-gray-200 text-base" x-text="exerciseTotalWords - exerciseRemainingWords"></span>
            / <span class="font-bold text-gray-200" x-text="exerciseTotalWords"></span> từ vựng
        </div>
    </div>

    {{-- Actions Box --}}
    <div class="exercise-options-body p-4 md:p-5">
        <div class="flex flex-col sm:flex-row gap-3 justify-center items-stretch">
            {{-- Xem lịch sử --}}
            <button @click="loadHistory()"
                    class="flex-1 min-w-[160px] px-6 py-3.5 bg-white border-2 border-red-200 text-red-700 rounded-2xl font-bold hover:bg-red-50 hover:border-red-400 transition-all flex items-center justify-center gap-2 shadow-[0_6px_18px_rgba(0,0,0,0.5)]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Lịch sử
            </button>
            {{-- Làm bài mới --}}
            <button @click="openChineseExerciseOptions(exerciseFormat)"
                    class="flex-1 min-w-[160px] relative overflow-hidden group px-6 py-3.5 bg-red-600 text-white rounded-2xl font-black shadow-[0_8px_20px_rgba(220,38,38,0.6)] hover:shadow-[0_12px_30px_rgba(220,38,38,0.7)] hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-2">
                <div class="absolute inset-0 bg-gradient-to-r from-red-500 to-orange-500 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <svg class="w-5 h-5 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                <span class="relative z-10">Làm bài mới</span>
            </button>
            {{-- Về Menu --}}
            <button @click="currentStep = 'options'"
                    class="flex-1 min-w-[160px] px-6 py-3.5 bg-white border-2 border-gray-300 text-gray-700 rounded-2xl font-bold hover:bg-gray-100 hover:border-gray-400 transition-all flex items-center justify-center gap-2 shadow-[0_6px_18px_rgba(0,0,0,0.5)]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Về Menu
            </button>
        </div>
    </div>
</div>
