{{-- ══════════════════════════════════════
     STEP: exercise-detail (CHINESE)
     Chi tiết từng câu trong một lần làm bài Hán ngữ
══════════════════════════════════════ --}}
<style>
    .exercise-detail-header {
        background: #172030 !important;
        border-color: rgba(248, 113, 113, 0.6) !important;
        border-width: 1px !important;
        border-style: solid !important;
        border-radius: 1rem !important;
        box-shadow: 0 10px 40px rgba(0,0,0,0.3) !important;
    }
    .detail-item {
        background: #1e293b !important;
        border-color: rgba(248, 113, 113, 0.4) !important;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2) !important;
    }
    .detail-item:hover {
        box-shadow: 0 8px 25px rgba(0,0,0,0.3) !important;
    }
    .detail-answer-dark {
        background: #0f172a !important;
    }
    .custom-scrollbar::-webkit-scrollbar {
        width: 0px !important;
        height: 0px !important;
    }
    .custom-scrollbar {
        -ms-overflow-style: none !important;
        scrollbar-width: none !important;
    }
</style>
<template x-if="currentStep === 'exercise-detail' && historyDetailSession">
    <div class="w-full mx-auto mt-0.5 p-2 md:p-3 animate-fade-in-up h-full flex flex-col" x-data="{ exerciseDetailFilter: 'all' }" x-cloak>
        <div class="exercise-detail-header mb-4 p-5 md:p-6 flex-shrink-0">
            <div class="flex items-start justify-between gap-4 flex-wrap mb-5">
                <div>
                    <div class="flex items-center gap-4 mb-2">
                        <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-orange-500 text-white rounded-2xl flex items-center justify-center text-2xl shadow-lg">🔍</div>
                        <h2 class="text-2xl md:text-3xl font-bold text-gray-100 tracking-tight">Chi Tiết Bài Làm</h2>
                    </div>
                    <div class="flex items-center gap-4 flex-wrap text-base text-gray-400 pl-1">
                        <span class="font-medium text-red-300"
                              x-text="historyDetailSession.session_type === 'hanzi_meaning' ? '汉 → Nghĩa' :
                                       historyDetailSession.session_type === 'meaning_hanzi' ? 'Vi → 汉' :
                                       historyDetailSession.session_type === 'pinyin_hanzi' ? 'Pi → 汉' :
                                       historyDetailSession.session_type === 'hanzi_pinyin' ? '汉 → Pi' :
                                       historyDetailSession.session_type === 'tone' ? 'Thanh điệu' : 'Bộ thủ'">
                        </span>
                        <span class="text-gray-500">·</span>
                        <span x-text="historyDetailSession.scoring_mode === 'MCQ' ? 'Trắc nghiệm' : 'Điền từ'"></span>
                        <span class="text-gray-500">·</span>
                        <span x-text="new Date(historyDetailSession.finished_at).toLocaleString('vi-VN')"></span>
                    </div>
                </div>
                <button @click="currentStep = 'exercise-history'"
                        class="bg-gray-800 text-gray-200 hover:bg-gray-700 px-6 py-2.5 rounded-2xl text-sm font-semibold transition-colors border border-gray-600 hover:shadow-lg flex-shrink-0">
                    ← Lịch sử
                </button>
            </div>

            {{-- Bộ lọc Đúng/Sai --}}
            <div class="flex gap-2 p-1.5 bg-gray-800 rounded-2xl w-fit">
                <button @click="exerciseDetailFilter = 'all'"
                        class="px-5 py-2 rounded-xl text-base font-semibold transition-all duration-300"
                        :class="exerciseDetailFilter === 'all' ? 'bg-gradient-to-r from-red-500 to-orange-500 text-white shadow-lg' : 'text-gray-400 hover:text-gray-200'">
                    Tất cả (<span x-text="historyDetailItems.length"></span>)
                </button>
                <button @click="exerciseDetailFilter = 'correct'"
                        class="px-5 py-2 rounded-xl text-base font-semibold transition-all duration-300"
                        :class="exerciseDetailFilter === 'correct' ? 'bg-gradient-to-r from-emerald-500 to-teal-600 text-white shadow-lg' : 'text-gray-400 hover:text-gray-200'">
                    ✅ Đúng (<span x-text="historyDetailItems.filter(i => i.answer?.is_correct === true || i.answer?.is_correct === 1).length"></span>)
                </button>
                <button @click="exerciseDetailFilter = 'incorrect'"
                        class="px-5 py-2 rounded-xl text-base font-semibold transition-all duration-300"
                        :class="exerciseDetailFilter === 'incorrect' ? 'bg-gradient-to-r from-red-500 to-rose-600 text-white shadow-lg' : 'text-gray-400 hover:text-gray-200'">
                    ❌ Sai (<span x-text="historyDetailItems.filter(i => i.answer?.is_correct === false || i.answer?.is_correct === 0).length"></span>)
                </button>
            </div>
        </div>

        {{-- ── DANH SÁCH CÂU CUỘN (CUỘN) ── --}}
        <div class="p-0 flex-1 overflow-y-auto custom-scrollbar">
            <div class="space-y-4">
                <template x-for="(item, idx) in historyDetailItems.filter(item =>
                    exerciseDetailFilter === 'all' ||
                    (exerciseDetailFilter === 'correct' && (item.answer?.is_correct === true || item.answer?.is_correct === 1)) ||
                    (exerciseDetailFilter === 'incorrect' && (item.answer?.is_correct === false || item.answer?.is_correct === 0))
                )" :key="idx">
                    <div class="detail-item rounded-2xl border-2 transition-all duration-300 overflow-hidden"
                         :class="(item.answer?.is_correct === true || item.answer?.is_correct === 1) ? 'border-emerald-500/50' : 'border-red-500/50'">

                        {{-- Question Header --}}
                        <div class="p-5 md:p-6 flex items-start gap-5 flex-wrap">
                            {{-- Số thứ tự --}}
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center text-sm font-black flex-shrink-0 shadow-lg"
                                 :class="(item.answer?.is_correct === true || item.answer?.is_correct === 1) ? 'bg-emerald-900/30 text-emerald-300 border border-emerald-500/50' : 'bg-red-900/30 text-red-300 border border-red-500/50'"
                                 x-text="idx + 1"></div>

                            {{-- Từ Hán & info --}}
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-3 flex-wrap">
                                    <span class="text-2xl font-serif font-bold text-gray-100" x-text="item.prompt"></span>
                                    <button @click="speakChinese ? speakChinese(item.prompt) : (window.speechSynthesis && window.speechSynthesis.speak(new SpeechSynthesisUtterance(item.prompt)))"
                                            class="p-2.5 text-gray-400 hover:text-red-400 hover:bg-red-900/30 rounded-xl transition-all duration-300 hover:shadow-lg"
                                            title="Nghe phát âm">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 5 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/></svg>
                                    </button>
                                    <span x-show="item.type"
                                          x-text="getChineseTypeLabel ? getChineseTypeLabel(item.type) : item.type"
                                          class="px-3 py-1 text-xs font-semibold rounded-full border bg-red-900/30 text-red-300 border-red-600/50 shadow-md">
                                    </span>
                                </div>
                                <div x-show="item.pronunciation" class="mt-2">
                                    <span class="text-sm font-mono text-gray-400 bg-gray-800 px-4 py-1.5 rounded-full border border-gray-600 shadow-md">
                                        Pinyin: <span x-text="item.pronunciation"></span>
                                    </span>
                                </div>
                            </div>

                            {{-- Điểm --}}
                            <div class="flex-shrink-0 flex items-center gap-3 px-4 py-2 rounded-2xl border shadow-lg"
                                 :class="(item.answer?.is_correct === true || item.answer?.is_correct === 1) ? 'bg-emerald-900/30 text-emerald-300 border-emerald-500/50' : 'bg-red-900/30 text-red-300 border-red-500/50'">
                                <span class="font-black text-xl" x-text="(item.answer?.is_correct === true || item.answer?.is_correct === 1) ? '✓' : '✗'"></span>
                                <span class="text-base font-semibold"><span x-text="item.answer?.points || 0"></span> điểm</span>
                            </div>
                        </div>

                        {{-- Answer area --}}
                        <div class="px-5 md:px-6 pb-5 md:pb-6 border-t border-gray-700/50 pt-4">

                            {{-- ĐIỀN TỪ --}}
                            <template x-if="historyDetailSession.scoring_mode === 'FILL' || !item.options || !item.options.length">
                                <div class="grid sm:grid-cols-2 gap-4">
                                    <div class="detail-answer-dark border border-emerald-500/50 rounded-2xl p-4 shadow-md">
                                        <div class="text-sm font-semibold text-emerald-300 mb-2">📖 Đáp án đúng</div>
                                        <div class="font-bold text-xl text-emerald-200" x-text="item.expected"></div>
                                    </div>
                                    <div :class="(item.answer?.is_correct === true || item.answer?.is_correct === 1) ? 'detail-answer-dark border-emerald-500/50' : 'detail-answer-dark border-red-500/50'"
                                         class="border rounded-2xl p-4 shadow-md">
                                        <div class="text-sm font-semibold mb-2"
                                             :class="(item.answer?.is_correct === true || item.answer?.is_correct === 1) ? 'text-emerald-300' : 'text-red-300'">✍️ Câu trả lời của bạn</div>
                                        <div class="font-bold text-xl"
                                             :class="(item.answer?.is_correct === true || item.answer?.is_correct === 1) ? 'text-emerald-200' : 'text-red-200'"
                                             x-text="item.answer?.user_answer || 'Chưa trả lời'"></div>
                                    </div>
                                </div>
                            </template>

                            {{-- TRẮC NGHIỆM (MCQ) --}}
                            <template x-if="historyDetailSession.scoring_mode !== 'FILL' && item.options && item.options.length">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <template x-for="opt in item.options" :key="opt.id">
                                        <div class="detail-answer-dark rounded-2xl px-4 py-3 flex items-center justify-between gap-3 text-base border transition-all duration-300 hover:shadow-md"
                                             :class="{
                                                 'border-emerald-500/50 text-emerald-200': opt.is_correct === true || opt.is_correct === 1,
                                                 'border-red-500/50 text-red-200': (opt.is_correct === false || opt.is_correct === 0) && String(opt.temp_index) === String(item.answer?.user_answer),
                                                 'border-gray-600/50 text-gray-300': (opt.is_correct === false || opt.is_correct === 0) && String(opt.temp_index) !== String(item.answer?.user_answer)
                                             }">
                                            <span class="font-medium" x-text="opt.option_text"></span>
                                            <span x-show="opt.is_correct === true || opt.is_correct === 1" class="text-emerald-400 font-bold flex-shrink-0 text-xl">✓</span>
                                            <span x-show="(opt.is_correct === false || opt.is_correct === 0) && String(opt.temp_index) === String(item.answer?.user_answer)"
                                                  class="text-red-400 font-bold flex-shrink-0 text-xl">✗</span>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>

                {{-- Empty filter state --}}
                <div x-show="historyDetailItems.filter(item =>
                    exerciseDetailFilter === 'all' ||
                    (exerciseDetailFilter === 'correct' && (item.answer?.is_correct === true || item.answer?.is_correct === 1)) ||
                    (exerciseDetailFilter === 'incorrect' && (item.answer?.is_correct === false || item.answer?.is_correct === 0))
                ).length === 0"
                     class="flex flex-col items-center justify-center h-56 text-center">
                    <div class="text-5xl mb-4">
                        <span x-show="exerciseDetailFilter === 'correct'">🎉</span>
                        <span x-show="exerciseDetailFilter === 'incorrect'">🌟</span>
                        <span x-show="exerciseDetailFilter === 'all'">📭</span>
                    </div>
                    <p class="text-gray-400 font-medium text-lg">
                        <span x-show="exerciseDetailFilter === 'correct'">Không có câu nào đúng!</span>
                        <span x-show="exerciseDetailFilter === 'incorrect'">Hoàn hảo! Không có câu nào sai!</span>
                        <span x-show="exerciseDetailFilter === 'all'">Chưa có dữ liệu chi tiết</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>
