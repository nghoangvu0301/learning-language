{{-- ══════════════════════════════════════════
     STEP: exercise-run — CLIENT-FIRST VERSION (English)
     Fill-in-blank / MCQ: same structure as Chinese, but blue colors
══════════════════════════════════════════ --}}
{{-- Styles moved to resources/css/exercise.css --}}
<div x-show="currentStep === 'exercise-run'" x-transition x-cloak class="max-w-6xl mx-auto mt-0.5 p-2 md:p-3 animate-fade-in-up"
     x-init="$nextTick(() => { 
         if (exerciseFormat === 'fill' && !fillAnswered) {
             const el = document.getElementById('fill-answer-input');
             if (el) el.focus();
         }
     })"
     @keydown.enter.window="
         if (currentStep !== 'exercise-run') return;
         if (exerciseFormat === 'fill') {
             if (!fillAnswered) {
                 if (currentFillAnswer && currentFillAnswer.trim()) confirmFillAnswer();
             } else {
                 nextQuestion();
             }
         }
     ">
    {{-- Top Controls Box --}}
    <div class="exercise-options-header mb-3 px-4 pt-3 pb-2.5">
        <div class="flex justify-between items-center mb-3 gap-3 flex-wrap">
            <button @click="closeExercise()" class="exercise-control-btn flex items-center gap-1 text-sm font-semibold rounded-xl transition-colors px-3 py-1.5 border">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Quay lại
            </button>
            <div class="flex items-center gap-2">
                <button @click="toggleAutoSpeak()"
                        class="exercise-control-btn text-xs px-3 py-1.5 rounded-full font-semibold flex items-center gap-1 border transition"
                        :class="autoSpeak ? 'border-blue-400 text-blue-300' : ''">
                    <span x-text="autoSpeak ? '🔊' : '🔇'"></span>
                    <span x-text="autoSpeak ? 'Tự động đọc' : 'Đã tắt'"></span>
                </button>
                <button @click="toggleContinuousReading()"
                        class="exercise-control-btn text-xs px-3 py-1.5 rounded-full font-semibold flex items-center gap-1 border transition"
                        :class="continuousReading ? 'border-blue-400 text-blue-300' : ''">
                    <span x-text="continuousReading ? '🔁' : '🔂'"></span>
                    <span>Đọc liên tục</span>
                </button>
                <span class="exercise-control-btn text-sm font-bold px-3 py-1 rounded-full border"
                      x-text="`${currentQuestionIndex + 1} / ${exerciseQuestions.length}`"></span>
            </div>
        </div>
    </div>

    {{-- Progress Box --}}
    <div class="exercise-options-body mb-3 p-4">
        {{-- Progress Bar --}}
        <div class="exercise-progress-bar-bg w-full rounded-full h-2 mb-3">
            <div class="exercise-progress-bar-fill h-2 rounded-full transition-all duration-500"
                 :style="`width: ${((currentQuestionIndex + 1) / exerciseQuestions.length) * 100}%`">
            </div>
        </div>

        {{-- Dot navigator --}}
        <div class="flex flex-wrap gap-1 justify-center">
            <template x-for="(q, idx) in exerciseQuestions" :key="q.temp_key">
                <button @click="goToMcqQuestion(idx)"
                        class="exercise-dot w-6 h-6 rounded-full text-[10px] font-bold transition-all border"
                        :class="{
                            'exercise-dot-answered': userAnswers[q.temp_key] !== undefined && idx !== currentQuestionIndex,
                            'exercise-dot-active scale-110': idx === currentQuestionIndex
                        }"
                        x-text="idx + 1">
                </button>
            </template>
        </div>
    </div>

    {{-- Question & Answer Box --}}
    <div class="exercise-question-box exercise-options-body p-4 md:p-5">
        <div class="text-left" x-show="exerciseQuestions.length > 0">
            {{-- Question area: reorganized --}}
            <div class="mb-6">
                {{-- Top row: exercise type + buttons --}}
                <div class="flex justify-between items-center mb-4 flex-wrap gap-3">
                    <span class="text-sm font-semibold text-gray-400 flex items-center gap-2"
                          x-text="
                              exerciseSessionType === 'fill' ? '🇺🇸 Điền từ tiếng Anh' :
                              '🎯 Trắc nghiệm tiếng Anh'
                          ">
                    </span>
                    <div class="flex items-center gap-2 flex-wrap">
                        <button @click="speakCurrentQuestion()"
                                class="exercise-control-btn flex items-center gap-1.5 px-3 py-1.5 rounded-xl transition-all border font-semibold text-xs">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"/></svg>
                            Phát âm
                        </button>
                        <button @click="openGoogleTranslatePopup(exerciseQuestions[currentQuestionIndex]?.prompt)"
                                class="exercise-control-btn flex items-center gap-1.5 px-3 py-1.5 rounded-xl transition-all border font-semibold text-xs">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12.48 10.92v3.28h7.84c-.24 1.84-.853 3.187-1.787 4.133-1.147 1.147-2.933 2.4-6.053 2.4-4.827 0-8.6-3.893-8.6-8.72s3.773-8.72 8.6-8.72c2.6 0 4.507 1.027 5.907 2.347l2.307-2.307C18.747 1.44 16.133 0 12.48 0 5.867 0 .307 5.387.307 12s5.56 12 12.173 12c3.573 0 6.267-1.173 8.373-3.36 2.16-2.16 2.84-5.213 2.84-7.667 0-.76-.053-1.467-.173-2.053H12.48z"/></svg>
                            Google Dịch
                        </button>
                    </div>
                </div>

                {{-- Từ cần dịch (smaller) --}}
                <div class="text-center mb-4">
                    <div class="text-2xl md:text-3xl font-black text-white drop-shadow-none"
                         x-text="exerciseQuestions[currentQuestionIndex] ? exerciseQuestions[currentQuestionIndex].prompt : ''">
                    </div>
                </div>

                {{-- Word type (below question) --}}
                <div class="text-center mb-4">
                    <span x-show="exerciseQuestions[currentQuestionIndex]?.type"
                          x-text="getTypeLabel(exerciseQuestions[currentQuestionIndex]?.type)"
                          class="px-3 py-1 text-xs font-bold rounded-full box-shadow-none"
                          :style="getTypeLabelStyle(exerciseQuestions[currentQuestionIndex]?.type)">
                    </span>
                </div>
            </div>

            {{-- ── ĐIỀN TỪ (FILL) ── --}}
            <div x-show="exerciseFormat === 'fill'" class="max-w-2xl mx-auto" x-cloak>
                <div class="flex justify-between items-center mb-3">
                    <span class="text-sm font-semibold text-gray-400">Nhập câu trả lời:</span>
                </div>

                <div class="relative">
                    <input type="text"
                           x-model="currentFillAnswer"
                           :disabled="fillAnswered || exerciseIsSubmitting"
                           id="fill-answer-input"
                           placeholder="Nhập câu trả lời..."
                           class="exercise-fill-input w-full px-4 py-2.5 md:py-3.5 text-lg md:text-xl font-medium rounded-xl border-2 outline-none transition-all duration-200 text-center"
                           x-effect="if (currentStep === 'exercise-run' && exerciseFormat === 'fill' && !fillAnswered) { $nextTick(() => { $el.focus(); }) }"
                           autocomplete="off">
                </div>

                {{-- Kết quả inline --}}
                <div x-show="fillAnswered" x-transition class="mt-4 rounded-2xl p-4 text-left border"
                     :class="isFillCorrect ? 'bg-emerald-900/30 border-emerald-500' : 'bg-red-900/30 border-red-500'">
                    
                    {{-- Trường hợp Đúng --}}
                    <div x-show="isFillCorrect" class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center text-xl flex-shrink-0">✅</div>
                        <div>
                            <p class="font-bold text-emerald-300">Chính xác!</p>
                            <p class="text-emerald-400 text-sm mt-0.5">Đáp án: <strong x-text="exerciseQuestions[currentQuestionIndex]?.expected"></strong></p>
                        </div>
                    </div>

                    {{-- Trường hợp Sai --}}
                    <div x-show="!isFillCorrect" class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center text-xl flex-shrink-0">❌</div>
                        <div class="flex-1">
                            <p class="font-bold text-red-300">Chưa đúng!</p>
                            <p class="text-red-400 text-sm mt-0.5">Bạn trả lời: <span class="line-through" x-text="currentFillAnswer"></span></p>
                            <p class="text-gray-300 text-sm mt-1">Đáp án đúng: <strong class="text-emerald-400 text-lg" x-text="exerciseQuestions[currentQuestionIndex]?.expected"></strong></p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── 4 Đáp án (MCQ) ── --}}
            <div x-show="exerciseFormat === 'mcq'" class="max-w-3xl mx-auto" x-cloak>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-4">
                    <template x-for="(opt, idx) in (exerciseQuestions[currentQuestionIndex] ? exerciseQuestions[currentQuestionIndex].options : [])" :key="opt.id">
                        <div @click="!mcqAnswered && selectAnswer(opt.id)"
                             class="mcq-option p-4 rounded-2xl border-2 transition-all relative text-left"
                             :class="{
                                 'cursor-pointer': !mcqAnswered,
                                 'cursor-default': mcqAnswered,
                                 'selected':   mcqSelectedOption === opt.id && !mcqAnswered,
                                 'correct':    mcqAnswered && opt.is_correct,
                                 'incorrect':  mcqAnswered && mcqSelectedOption === opt.id && !opt.is_correct,
                                 'dimmed':     mcqAnswered && !opt.is_correct && mcqSelectedOption !== opt.id
                             }"
                             :data-option-id="opt.id">
                            <div class="flex items-center gap-3 pr-8">
                                <span class="mcq-option-label w-8 h-8 rounded-xl flex items-center justify-center text-sm font-black flex-shrink-0"
                                      :class="{
                                          'bg-emerald-900 text-emerald-200 border-emerald-500': mcqAnswered && opt.is_correct,
                                          'bg-red-900 text-red-200 border-red-500': mcqAnswered && mcqSelectedOption === opt.id && !opt.is_correct,
                                          'bg-red-900/50 text-red-200 border-red-500/50': mcqSelectedOption === opt.id && !mcqAnswered
                                      }"
                                      x-text="String.fromCharCode(65 + idx)"></span>
                                <span class="flex-1 text-lg font-bold" x-text="opt.option_text"></span>
                            </div>
                            <div x-show="mcqAnswered && opt.is_correct" class="answer-sticker sticker-correct"><span>✓</span></div>
                            <div x-show="mcqAnswered && mcqSelectedOption === opt.id && !opt.is_correct" class="answer-sticker sticker-incorrect"><span>✗</span></div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    {{-- Footer Navigation Box --}}
    <div class="exercise-options-body mt-3 px-4 py-3 flex items-center justify-between gap-3 flex-wrap">
        {{-- Câu trước --}}
        <button @click="prevQuestion()"
                :disabled="currentQuestionIndex === 0"
                class="exercise-control-btn px-5 py-2.5 rounded-xl font-semibold text-sm transition disabled:opacity-40 disabled:cursor-not-allowed flex items-center gap-1 border">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Câu trước
        </button>

        {{-- Xác nhận / Tiếp / Hoàn thành --}}
        <div class="flex gap-2 flex-1 justify-center">
            <button x-show="(exerciseFormat === 'mcq' && !mcqAnswered) || (exerciseFormat === 'fill' && !fillAnswered)"
                    @click="exerciseFormat === 'mcq' ? confirmMcqAnswer() : confirmFillAnswer()"
                    :disabled="(exerciseFormat === 'mcq' && mcqSelectedOption === null && mcqSelectedOption !== 0) || (exerciseFormat === 'fill' && !currentFillAnswer) || exerciseIsSubmitting"
                    class="exercise-run-blue-btn relative overflow-hidden group px-8 py-2.5 text-white rounded-xl font-black shadow-none hover:-translate-y-0.5 transition-all duration-200 disabled:opacity-50 disabled:hover:translate-y-0">
                <span class="relative z-10">✓ XÁC NHẬN</span>
            </button>

            <div x-show="(exerciseFormat === 'mcq' && mcqAnswered) || (exerciseFormat === 'fill' && fillAnswered)" class="flex gap-2">
                <button x-show="currentQuestionIndex + 1 < exerciseQuestions.length"
                        @click="nextQuestion()"
                        class="exercise-run-blue-btn relative overflow-hidden group px-8 py-2.5 text-white rounded-xl font-black shadow-none hover:-translate-y-0.5 transition-all duration-200">
                    <span class="relative z-10 flex items-center gap-1">
                        Câu tiếp
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                    </span>
                </button>
                <button x-show="currentQuestionIndex + 1 >= exerciseQuestions.length"
                        @click="nextQuestion()" :disabled="exerciseIsSubmitting"
                        class="exercise-run-blue-btn relative overflow-hidden group px-8 py-2.5 text-white rounded-xl font-black shadow-none hover:-translate-y-0.5 transition-all duration-200 disabled:opacity-50 disabled:hover:translate-y-0 flex items-center justify-center gap-2 min-w-[140px]">
                    <span class="relative z-10 flex items-center gap-2">
                        <span x-show="!exerciseIsSubmitting">🎉 HOÀN THÀNH</span>
                        <span x-show="exerciseIsSubmitting" class="flex items-center gap-1">
                            <div class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
                            Đang nộp...
                        </span>
                    </span>
                </button>
            </div>
        </div>

        {{-- Nộp sớm --}}
        <button @click="submitEarlyFinish()" :disabled="exerciseIsSubmitting"
                class="exercise-control-btn px-4 py-2.5 text-sm font-semibold rounded-xl transition disabled:opacity-50 flex items-center gap-1 border">
            <span x-show="!exerciseIsSubmitting" class="flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2H9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Nộp sớm
            </span>
            <span x-show="exerciseIsSubmitting" class="flex items-center gap-1">
                <div class="w-4 h-4 border-2 border-blue-600/30 border-t-blue-600 rounded-full animate-spin"></div>
                Đang nộp...
            </span>
        </button>
    </div>
</div>
