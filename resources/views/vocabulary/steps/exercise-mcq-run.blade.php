<template x-if="currentStep === 'exercise-mcq-run'">
    <div class="max-w-6xl mx-auto mt-0.5 p-2 md:p-3 animate-fade-in-up">
        {{-- ════════════════════════════════════════════════════════════════════ --}}
        {{-- 🔝 HEADER: Info + Progress + Countdown --}}
        {{-- ════════════════════════════════════════════════════════════════════ --}}
        <div class="flex items-center justify-between mb-2 md:mb-3">
            {{-- Left: Title + Back --}}
            <div class="flex items-center gap-2">
                <button @click="confirmExitExercise()"
                    class="btn-ghost p-1.5 rounded-full hover:bg-white/5 transition">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </button>
                <div>
                    <h2 class="text-base md:text-lg font-semibold text-white flex items-center gap-2">
                        <span>Trắc nghiệm</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] uppercase tracking-wider font-bold bg-blue-500/10 text-blue-400" x-show="isReviewMode">Review</span>
                    </h2>
                    <div class="text-xs text-slate-500 mt-0.5">
                        <span x-text="activeList?.name || 'Danh sách'"></span>
                    </div>
                </div>
            </div>
            {{-- Right: Speaker + Score --}}
            <div class="flex items-center gap-3">
                <button @click="speakWord(getCurrentQuestion()?.prompt)" class="btn-ghost p-1.5 rounded-full hover:bg-white/5 transition" :class="{'text-blue-400': autoSpeakEnabled}" title="Phát âm">
                    <svg class="w-5 h-5" :class="autoSpeakEnabled ? 'text-blue-400' : 'text-slate-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"></path>
                    </svg>
                </button>
                <div class="flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-800/50 border border-slate-700/50">
                    <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8 2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                    </svg>
                    <span class="text-sm font-bold text-white" x-text="score"></span>
                </div>
            </div>
        </div>

        {{-- Progress Bar --}}
        <div class="mb-3 md:mb-4">
            <div class="flex items-center justify-between mb-1">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-medium text-slate-400">Câu hỏi</span>
                    <span class="text-xs font-bold text-blue-400" x-text="`${currentExerciseIndex + 1}`"></span>
                    <span class="text-xs text-slate-500">/</span>
                    <span class="text-xs text-slate-500" x-text="exerciseQuestions.length"></span>
                </div>
                <div class="flex items-center gap-1 text-[10px] text-slate-500" x-show="!isReviewMode">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span x-text="`Giới hạn: ${timeLimit}s`"></span>
                </div>
            </div>
            <div class="h-1.5 bg-slate-800 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-blue-500 to-blue-400 transition-all duration-300"
                    :style="`width: ${((currentExerciseIndex + (mcqAnswered ? 1 : 0)) / exerciseQuestions.length) * 100}%`">
                </div>
            </div>
            {{-- Timer --}}
            <div class="mt-1 flex justify-end" x-show="!isReviewMode">
                <div class="flex items-center gap-1.5 px-2 py-0.5 rounded-lg"
                    :class="{
                        'bg-red-500/10 text-red-400': timeLeft <= 5,
                        'bg-amber-500/10 text-amber-400': timeLeft <= 10 && timeLeft > 5,
                        'bg-slate-800/50 text-slate-400': timeLeft > 10
                    }">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-[11px] font-mono font-bold" x-text="timeLeft"></span>
                </div>
            </div>
        </div>

        {{-- ════════════════════════════════════════════════════════════════════ --}}
        {{-- 📝 QUESTION CARD --}}
        {{-- ════════════════════════════════════════════════════════════════════ --}}
        <div class="bg-gradient-to-br from-slate-800/50 to-slate-800/30 border border-slate-700/50 rounded-2xl p-4 md:p-6 mb-3 md:mb-4 backdrop-blur-sm">
            
            {{-- Word Question --}}
            <div class="mb-4 md:mb-6 text-center">
                <div class="flex items-center justify-center gap-2 mb-2">
                    <span class="text-[11px] uppercase tracking-wider font-bold text-slate-500">Từ cần chọn</span>
                    <button @click="speakWord(getCurrentQuestion()?.prompt)"
                        class="p-1 rounded hover:bg-white/5 transition">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"></path>
                        </svg>
                    </button>
                </div>
                <p class="text-2xl md:text-3xl font-bold text-white" x-text="getCurrentQuestion()?.prompt"></p>
            </div>

            {{-- Options --}}
            <div class="grid grid-cols-1 gap-2 md:gap-3">
                <template x-for="(opt, idx) in getCurrentQuestion()?.options || []" :key="opt.id || idx">
                    <button 
                        @click="!mcqAnswered && selectMcqOption(opt.id)"
                        class="relative text-left p-3 md:p-4 rounded-xl border-2 transition-all duration-200 overflow-hidden"
                        :class="{
                            'bg-blue-500/10 border-blue-500 text-blue-400': !mcqAnswered && selectedMcqOption === opt.id,
                            'bg-emerald-500/10 border-emerald-500 text-emerald-400': mcqAnswered && opt.is_correct,
                            'bg-red-500/10 border-red-500 text-red-400 line-through': mcqAnswered && selectedMcqOption === opt.id && !opt.is_correct,
                            'bg-slate-800/30 border-slate-700/50 text-slate-300 hover:bg-slate-800/50': !mcqAnswered && selectedMcqOption !== opt.id,
                            'bg-slate-800/20 border-slate-700/30 text-slate-500': mcqAnswered && selectedMcqOption !== opt.id && !opt.is_correct
                        }"
                        :disabled="mcqAnswered">
                        
                        {{-- Option Letter --}}
                        <div class="absolute top-0 left-0 h-full flex items-center pl-3">
                            <span class="text-lg font-bold" x-text="String.fromCharCode(65 + idx) + '.'"></span>
                        </div>
                        
                        {{-- Content --}}
                        <div class="pl-10">
                            <p class="text-base md:text-lg font-medium leading-relaxed" x-text="opt.option_text"></p>
                        </div>
                        
                        {{-- Checkmark --}}
                        <div x-show="mcqAnswered && opt.is_correct" 
                             class="absolute right-4 top-1/2 -translate-y-1/2">
                            <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                    </button>
                </template>
            </div>

            {{-- Result Feedback --}}
            <div x-show="mcqAnswered" class="mt-4 animate-fade-in">
                <div class="p-4 rounded-xl border"
                     :class="fillCorrect ? 'bg-emerald-500/10 border-emerald-500/30' : 'bg-red-500/10 border-red-500/30'">
                    <div class="flex items-start gap-3">
                        <div class="p-2 rounded-full"
                             :class="fillCorrect ? 'bg-emerald-500/20' : 'bg-red-500/20'">
                            <svg class="w-6 h-6" :class="fillCorrect ? 'text-emerald-400' : 'text-red-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path x-show="fillCorrect" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                <path x-show="!fillCorrect" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-semibold" :class="fillCorrect ? 'text-emerald-400' : 'text-red-400'" 
                                x-text="fillCorrect ? 'Đúng rồi!' : 'Chưa chính xác'"></h4>
                            <p class="text-sm text-slate-400 mt-1" x-text="`Đáp án đúng là: ${getCurrentQuestion()?.options?.find(o => o.is_correct)?.option_text}`"></p>
                        </div>
                        <button @click="speakWord(getCurrentQuestion()?.expected || getCurrentQuestion()?.options?.find(o => o.is_correct)?.option_text)"
                            class="p-2 hover:bg-white/5 rounded-lg transition">
                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- ════════════════════════════════════════════════════════════════════ --}}
        {{-- 👉 ACTION BUTTONS --}}
        {{-- ════════════════════════════════════════════════════════════════════ --}}
        <div class="flex items-center justify-between">
            {{-- Left: Keyboard hint --}}
            <div class="hidden sm:flex items-center gap-1 text-[11px] text-slate-600">
                <kbd class="px-1.5 py-0.5 bg-slate-800 rounded border border-slate-700">1-4</kbd>
                <span>Chọn đáp án</span>
                <span class="mx-1">•</span>
                <kbd class="px-1.5 py-0.5 bg-slate-800 rounded border border-slate-700">Enter</kbd>
                <span x-show="!mcqAnswered">Xác nhận</span>
                <span x-show="mcqAnswered">Tiếp tục</span>
            </div>
            
            {{-- Right: Main Button --}}
            <div class="ml-auto">
                <template x-if="!mcqAnswered">
                    <button @click="confirmMcqAnswer()" 
                        :disabled="!selectedMcqOption && selectedMcqOption !== 0"
                        class="btn-primary px-6 py-2.5 rounded-xl font-semibold disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>Xác nhận</span>
                    </button>
                </template>
                <template x-if="mcqAnswered">
                    <button @click="nextMcqQuestion()" 
                        class="btn-primary px-6 py-2.5 rounded-xl font-semibold flex items-center gap-2">
                        <span x-text="currentExerciseIndex + 1 >= exerciseQuestions.length ? 'Xem kết quả' : 'Câu tiếp theo'"></span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path>
                        </svg>
                    </button>
                </template>
            </div>
        </div>
    </div>
</template>
