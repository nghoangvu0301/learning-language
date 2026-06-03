{{-- ══════════════════════════════════════════
     STEP: writing-run
     Luyện Viết - Làm bài (điền từ vào chỗ trống)
══════════════════════════════════════════ --}}
<template x-if="currentStep === 'writing-run'">
    <div class="w-full animate-fade-in-up flex flex-col h-full">
        
        {{-- ==================== BOX 1: HEADER + PROGRESS ==================== --}}
        <div class="bg-[#0f172a] border border-slate-700/50 rounded-2xl px-6 py-4 shadow-xl mb-4 w-full">
            <div class="flex justify-between items-center mb-3">
                <div>
                    <h2 class="text-2xl font-bold text-white tracking-tight flex items-center gap-3">
                        <span>✍️</span> Luyện Viết
                    </h2>
                    <p class="text-sm text-slate-400 mt-1">
                        Đoạn <span x-text="writingCurrentSegment + 1"></span>/<span x-text="writingSegments.length"></span>
                        · Còn <span x-text="writingRemainingBlanks"></span> từ cần điền
                    </p>
                </div>
                <button @click="goToWritingOptions()"
                        class="flex items-center gap-2 text-sm font-bold text-white/80 hover:text-white bg-white/10 hover:bg-white/20 px-5 py-2.5 rounded-xl transition-all border border-white/10">
                    ✕ Thoát
                </button>
            </div>

            {{-- Progress bar --}}
            <div class="w-full bg-[#0f172a] rounded-full h-2 overflow-hidden">
                <div class="bg-gradient-to-r from-teal-500 to-emerald-500 h-full rounded-full transition-all duration-500"
                     :style="'width: ' + ((writingCurrentSegment + 1) / writingSegments.length * 100) + '%'"></div>
            </div>
        </div>

        {{-- ==================== BOX 2: PHÁT ÂM + THỐNG KÊ + TỐC ĐỘ ==================== --}}
        <div class="bg-[#0f172a] border border-slate-700/50 rounded-2xl px-6 py-4 shadow-xl mb-4 w-full">
            <div class="flex flex-wrap justify-between items-center gap-4">
                <button @click="speakWritingSegment()"
                        class="flex items-center gap-3 px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-bold text-sm transition-all shadow-xl">
                    <span x-show="!writingSpeechPlaying">🔊 Phát đoạn này</span>
                    <span x-show="writingSpeechPlaying">⏸️ Đang phát...</span>
                </button>

                <div class="flex items-center gap-6 text-sm text-slate-400">
                    <span>✅ <span class="text-white font-bold" x-text="writingFilledBlanks"></span> đã điền</span>
                    <span>✔️ <span class="text-green-400 font-bold" x-text="writingCorrectBlanks"></span> đúng</span>
                    <span>❌ <span class="text-red-400 font-bold" x-text="writingWrongBlanks"></span> sai</span>
                </div>

                <div class="flex items-center gap-3">
                    <span class="text-sm text-slate-400 font-medium">Tốc độ:</span>
                    <input type="range" x-model="speechRate" @input="changeSpeechRate($event.target.value)"
                           min="0.5" max="2" step="0.05"
                           class="w-24 h-2 bg-slate-600 rounded-lg appearance-none cursor-pointer accent-teal-600">
                    <span class="text-sm text-slate-400 font-mono font-bold" x-text="speechRate.toFixed(1) + 'x'"></span>
                </div>
            </div>
        </div>

        {{-- ==================== BOX 3: ĐOẠN VĂN VỚI BLANKS ==================== --}}
        <div class="mb-4 flex-1">
            <div class="p-8 h-full">
                <div class="flex justify-between items-center gap-4 mb-4">
                    <button @click="prevWritingSegment()"
                            :disabled="writingCurrentSegment === 0"
                            class="flex items-center gap-2 px-4 py-2 rounded-xl font-bold text-sm transition-all border"
                            :class="writingCurrentSegment > 0
                                ? 'bg-[#0f172a] text-slate-300 border-slate-600 hover:bg-slate-800 cursor-pointer'
                                : 'bg-slate-800/50 text-slate-600 border-slate-700 cursor-not-allowed'">
                        ⬅️ Câu trước
                    </button>

                    <template x-if="writingCurrentSegment < writingSegments.length - 1">
                        <button @click="nextWritingSegment()"
                                class="flex items-center gap-2 px-4 py-2 rounded-xl font-bold text-sm transition-all bg-teal-600 hover:bg-teal-700 text-white shadow-xl border border-teal-500 cursor-pointer">
                            Câu tiếp theo ➡️
                        </button>
                    </template>

                    <template x-if="writingCurrentSegment >= writingSegments.length - 1">
                        <button @click="submitWriting()"
                                :disabled="writingSaving"
                                class="flex items-center gap-2 px-4 py-2 rounded-xl font-bold text-sm transition-all bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white shadow-xl border border-emerald-500 cursor-pointer">
                            <span x-show="!writingSaving">📥 Nộp bài</span>
                            <span x-show="writingSaving" class="flex items-center gap-2">
                                <div class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
                                Đang nộp...
                            </span>
                        </button>
                    </template>
                </div>

                <div class="text-xl leading-relaxed text-slate-200 font-serif" style="line-height: 2.5;">
                    <template x-for="(word, wIndex) in writingCurrentWords" :key="writingCurrentSegment + '_' + wIndex">
                        <span class="writing-word inline-block" :style="'animation-delay: ' + (wIndex * 0.03) + 's;'">
                            {{-- Nếu word là blank (___) --}}
                            <template x-if="word === '___'">
                                <input type="text"
                                       :id="'writing-blank-' + writingCurrentSegment + '-' + writingGetBlankIndex(wIndex)"
                                       :data-blank-index="writingGetBlankIndex(wIndex)"
                                       x-init="writingEnsureBlank(wIndex)"
                                       :value="writingGetBlankValue(wIndex)"
                                       @input="writingTypingBlank(wIndex, $event.target.value)"
                                       @blur="writingValidateBlank(wIndex)"
                                       @keydown.enter="writingNextBlank($event)"
                                       @click="$el.focus()"
                                       class="writing-blank-input inline-block align-middle mx-2 px-4 pb-0 pt-0 border-b-2 border-dotted bg-transparent text-center font-bold outline-none transition-all duration-150 cursor-text"
                                       :class="{
                                           'correct': writingGetBlankColor(wIndex) === 'correct',
                                           'wrong': writingGetBlankColor(wIndex) === 'wrong',
                                           'pending': writingGetBlankColor(wIndex) === 'pending'
                                       }"
                                       :style="'width: ' + writingGetBlankWidth(wIndex) + '; min-width: 12ch; max-width: 36ch; pointer-events: auto; line-height: 1.2; vertical-align: text-bottom; border-bottom-width: ' + (writingGetBlankValue(wIndex).length > 0 ? '0px' : '2px') + ';'"
                                       maxlength="50"
                                       autocomplete="off"
                                       tabindex="0">
                            </template>
                            
                            {{-- Nếu là từ bình thường --}}
                            <template x-if="word !== '___'">
                                <span class="mx-1" x-text="word"></span>
                            </template>
                        </span>
                    </template>
                </div>
            </div>
        </div>

    </div>
</template>

<style>
    .writing-blank-input {
        vertical-align: text-bottom;
        line-height: 1.2;
        padding-bottom: 0.1rem;
    }
    .writing-blank-input:focus,
    .writing-blank-input:focus-visible {
        border-bottom-width: 1px;
        outline: none !important;
        box-shadow: none !important;
    }
    .writing-blank-input.correct,
    .writing-blank-input.correct:focus,
    .writing-blank-input.correct:focus-visible {
        border-bottom-color: #22c55e !important;
        color: #22c55e;
    }
    .writing-blank-input.wrong,
    .writing-blank-input.wrong:focus {
        border-bottom-color: #ef4444 !important;
        color: #ef4444;
    }
    .writing-blank-input.pending,
    .writing-blank-input.pending:focus {
        border-bottom-color: #64748b !important;
        color: #94a3b8;
    }

    .writing-word {
        display: inline-block;
        opacity: 0;
        transform: scale(0.92);
        animation: writing-word-pop 0.28s ease-out forwards;
    }

    @keyframes writing-word-pop {
        from {
            opacity: 0;
            transform: scale(0.92);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
</style>