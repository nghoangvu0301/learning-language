{{-- ══════════════════════════════════════════
     STEP: writing-result
     Luyện Viết - Kết quả & Xem chi tiết
══════════════════════════════════════════ --}}
<template x-if="currentStep === 'writing-result'">
    <div>
        {{-- ============ VIEW 1: KẾT QUẢ (ẩn khi xem chi tiết) ============ --}}
        <div x-show="!writingShowDetail" class="max-w-4xl mx-auto w-full animate-fade-in-up">
            {{-- BOX 1: HEADER --}}
            <div class="flex justify-between items-center mb-3 bg-[#1e293b] border border-slate-700/50 rounded-xl p-4 shadow-lg">
                <div>
                    <h2 class="text-2xl font-bold text-white tracking-tight flex items-center gap-2">
                        <span>✅</span> Kết Quả Luyện Viết
                    </h2>
                    <p class="text-xs text-slate-300 mt-0.5" x-text="'Hoàn thành lúc ' + new Date().toLocaleString('vi-VN')"></p>
                </div>
                <button @click="goToWritingOptions()"
                        class="flex items-center gap-1.5 text-xs font-bold text-white/80 hover:text-white bg-white/10 hover:bg-white/20 px-3.5 py-1.5 rounded-lg transition-all border border-white/10">
                    ✕ Đóng
                </button>
            </div>

            {{-- BOX 2: ĐIỂM SỐ --}}
            <div class="bg-[#1e293b] border border-slate-700/50 rounded-xl p-6 shadow-lg mb-3 text-center">
                <div class="text-6xl font-black mb-2" 
                     :class="writingScore >= 80 ? 'text-green-400' : (writingScore >= 50 ? 'text-yellow-400' : 'text-red-400')"
                     x-text="writingScore + '%'"></div>
                <p class="text-lg text-white font-bold mb-1" 
                   x-text="writingScore >= 80 ? '🎉 Xuất sắc!' : (writingScore >= 50 ? '💪 Khá tốt!' : '📚 Cần cố gắng thêm')"></p>
                <div class="flex justify-center gap-6 text-sm text-slate-400 mt-2">
                    <span>📝 Tổng số từ: <span class="text-white font-bold" x-text="writingTotalBlank"></span></span>
                    <span>✅ Đúng: <span class="text-green-400 font-bold" x-text="writingCorrectBlank"></span></span>
                    <span>❌ Sai: <span class="text-red-400 font-bold" x-text="writingTotalBlank - writingCorrectBlank"></span></span>
                </div>
            </div>

            {{-- BOX 3: NÚT XEM CHI TIẾT --}}
            <div class="bg-[#1e293b] border border-slate-700/50 rounded-xl p-4 shadow-lg mb-3">
                <button @click="writingShowDetail = true" 
                        class="w-full flex items-center justify-center gap-2 px-4 py-3 rounded-xl font-bold text-sm transition-all bg-[#0f172a] hover:bg-slate-800 text-teal-300 border border-slate-600">
                    🔍 Xem chi tiết
                </button>
            </div>

            {{-- BOX 5: CÁC NÚT HÀNH ĐỘNG --}}
            <div class="bg-[#1e293b] border border-slate-700/50 rounded-xl p-4 shadow-lg">
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <button @click="goToWritingOptions()"
                            class="flex items-center justify-center gap-2 px-5 py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-bold text-sm transition-all shadow-lg">
                        ✍️ Luyện tập thêm
                    </button>
                    <button @click="loadWritingHistory(); writingStep = 'history'; currentStep = 'writing-history'"
                            class="flex items-center justify-center gap-2 px-5 py-3 bg-[#0f172a] hover:bg-slate-800 text-slate-300 rounded-xl font-bold text-sm transition-all border border-slate-600">
                        📋 Xem lịch sử
                    </button>
                </div>
            </div>
        </div>

        {{-- ============ VIEW 2: CHI TIẾT (khi bấm xem chi tiết) ============ --}}
        <div x-show="writingShowDetail" class="max-w-[calc(100%-3cm)] mx-auto w-full animate-fade-in-up">
            <div class="space-y-4">
                {{-- Header chi tiết riêng --}}
                <div class="bg-[#1e293b] border border-slate-700/50 rounded-3xl p-4 shadow-lg">
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
                        <div>
                            <h2 class="text-xl font-bold text-white tracking-tight flex items-center gap-2">
                                <span>📝</span> Chi Tiết Bài Viết
                            </h2>
                            <p class="text-xs text-slate-400 mt-0.5">
                                Điểm: <span class="text-teal-400 font-bold" x-text="writingScore + '%'"> </span>
                                · Đúng: <span class="text-green-400 font-bold" x-text="writingCorrectBlank"></span>/<span x-text="writingTotalBlank"></span>
                            </p>
                        </div>
                        <button @click="writingShowDetail = false"
                                class="flex items-center gap-1.5 text-xs font-bold text-white/80 hover:text-white bg-white/10 hover:bg-white/20 px-3.5 py-1.5 rounded-lg transition-all border border-white/10">
                            ⬅️ Quay lại
                        </button>
                    </div>
                </div>

                {{-- Nội dung chi tiết --}}
                <div class="pb-8">
                    <div class="bg-[#111827] border border-slate-700/40 rounded-2xl p-5 shadow-lg">
                        <div class="text-base leading-relaxed font-serif text-slate-200" style="line-height: 2;">
                            <template x-for="(segment, segIndex) in writingSegments" :key="segIndex">
                                <template x-for="(wordItem, wIndex) in getWritingSegmentWords(segment, segIndex)" :key="segIndex + '-' + wIndex">
                                    <span>
                                        <template x-if="wordItem.isBlank">
                                            <span class="font-bold"
                                                  :class="wordItem.isCorrect ? 'text-green-400' : 'text-red-400'"
                                                  x-text="wordItem.userWord || '...'"></span>
                                            <template x-if="!wordItem.isCorrect">
                                                <span class="text-slate-500"> → </span>
                                                <span class="text-green-400 font-bold" x-text="wordItem.correctWord"></span>
                                            </template>
                                        </template>
                                        <template x-if="!wordItem.isBlank">
                                            <span class="text-slate-300 mx-0.5" x-text="wordItem.word + ' '"></span>
                                        </template>
                                    </span>
                                </template>
                                <template x-if="segIndex < writingSegments.length - 1">
                                    <template x-if="String(segment.original).trim().match(/[.?!]$/)">
                                        <span class="text-slate-500"> </span>
                                    </template>
                                    <template x-if="!String(segment.original).trim().match(/[.?!]$/)">
                                        <span class="text-slate-500">.</span>
                                        <span class="text-slate-500"> </span>
                                    </template>
                                </template>
                            </template>
                        </div>
                    </div>
                </div>

                {{-- Nút quay lại ở cuối --}}
                <div class="text-center pb-8">
                    <button @click="writingShowDetail = false"
                            class="inline-flex items-center gap-2 px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-bold text-sm transition-all shadow-lg">
                        ⬅️ Quay lại kết quả
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
