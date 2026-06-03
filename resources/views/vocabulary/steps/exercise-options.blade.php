{{-- ══════════════════════════════════════════
     STEP: exercise-options (English intermediate practice configuration)
══════════════════════════════════════════ --}}
{{-- Styles moved to resources/css/exercise.css --}}

<template x-if="currentStep === 'exercise-options'">
    <div class="max-w-4xl mx-auto w-full mt-0 px-3 sm:px-4 py-4 animate-fade-in-up">
        
        <div class="exercise-options-surface rounded-2xl overflow-visible">
            
            {{-- Header --}}
            <div class="exercise-options-header px-8 py-6 flex justify-between items-center flex-wrap gap-4 relative overflow-hidden">
                <div class="absolute right-0 top-0 w-64 h-64 bg-white/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3"></div>
                <div class="relative z-10 flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center text-2xl shadow-[0_4px_10px_rgba(0,0,0,0.5)]">📝</div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 tracking-tight" x-text="exerciseFormat === 'mcq' ? 'Bài Tập Trắc Nghiệm' : 'Bài Tập Điền Từ'"></h2>
                        <p class="text-blue-600 font-medium text-sm mt-1">Chọn dạng câu hỏi để luyện tập</p>
                    </div>
                </div>
                <button @click="closeExercise()" class="relative z-10 text-gray-500 hover:text-gray-800 bg-white/60 hover:bg-white px-4 py-2 rounded-xl text-sm font-semibold transition-all">✕ Đóng</button>
            </div>

            <div class="exercise-options-body p-8">
                {{-- 🔥 BANNER BÀI TẬP ĐANG DỞ --}}
                <div x-show="hasPendingExercise" x-transition
                     class="mb-8 p-5 bg-gradient-to-r from-amber-50 to-yellow-50 border border-amber-200 rounded-2xl flex flex-col md:flex-row items-center justify-between gap-4 shadow-[0_8px_15px_rgba(0,0,0,0.5)]">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-white rounded-xl shadow-[0_8px_15px_rgba(0,0,0,0.5)] flex items-center justify-center text-2xl">📀</div>
                        <div>
                            <p class="font-bold text-amber-800 text-lg">Bài tập đang dở dang!</p>
                            <p class="text-sm text-amber-700 font-medium mt-1">
                                Tiến độ: <span class="bg-amber-200 text-amber-800 px-2 py-0.5 rounded-md mx-1" x-text="pendingExerciseInfo?.answersCount + '/' + pendingExerciseInfo?.totalQuestions"></span>
                                chế độ <span class="font-bold" x-text="pendingExerciseInfo?.exerciseFormat === 'fill' ? 'Điền từ' : 'Trắc nghiệm'"></span>
                            </p>
                            <p class="text-xs text-amber-600 mt-1">Đã lưu lúc: <span x-text="new Date(pendingExerciseInfo?.savedAt).toLocaleString()"></span></p>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button @click="handleStartOrResume(exerciseSessionType)" 
                                class="whitespace-nowrap px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl font-bold transition-colors shadow-[0_8px_15px_rgba(0,0,0,0.5)]">
                            ▶ TIẾP TỤC
                        </button>
                        <button @click="resetAndStartNewExercise()" 
                                class="whitespace-nowrap px-5 py-2.5 bg-white border border-amber-300 hover:bg-amber-100 text-amber-700 rounded-xl font-bold transition-colors shadow-[0_8px_15px_rgba(0,0,0,0.5)]">
                            🔄 BẮT ĐẦU MỚI
                        </button>
                    </div>
                </div>

                {{-- 🔥 OPTIONS GRID --}}
                <div :class="hasPendingExercise ? 'opacity-50 pointer-events-none grayscale-[50%]' : ''">
                    {{-- Chọn số câu --}}
                    <div class="mb-8">
                        <h3 class="text-sm font-bold text-gray-500 uppercase tracking-widest mb-4">Số câu bài tập</h3>
                        <div class="grid grid-cols-3 gap-4">
                            <label class="cursor-pointer group relative">
                                <input type="radio" x-model="questionCount" value="20" class="hidden">
                                <div class="p-5 rounded-2xl border-2 transition-all duration-200 text-center h-full"
                                     :class="questionCount == 20 ? 'border-blue-500 bg-blue-50 shadow-[0_8px_15px_rgba(0,0,0,0.5)]' : 'border-gray-100 bg-gray-50 hover:border-blue-200 hover:bg-white'">
                                    <div class="text-2xl font-bold mb-1" :class="questionCount == 20 ? 'text-blue-800' : 'text-gray-700'">20</div>
                                    <div class="text-xs font-medium" :class="questionCount == 20 ? 'text-blue-600' : 'text-gray-500'">Câu</div>
                                </div>
                                <div x-show="questionCount == 20" class="absolute -top-2 -right-2 w-6 h-6 bg-blue-500 text-white rounded-full flex items-center justify-center shadow-[0_8px_15px_rgba(0,0,0,0.5)]">✓</div>
                            </label>
                            <label class="cursor-pointer group relative">
                                <input type="radio" x-model="questionCount" value="50" class="hidden">
                                <div class="p-5 rounded-2xl border-2 transition-all duration-200 text-center h-full"
                                     :class="questionCount == 50 ? 'border-blue-500 bg-blue-50 shadow-[0_8px_15px_rgba(0,0,0,0.5)]' : 'border-gray-100 bg-gray-50 hover:border-blue-200 hover:bg-white'">
                                    <div class="text-2xl font-bold mb-1" :class="questionCount == 50 ? 'text-blue-800' : 'text-gray-700'">50</div>
                                    <div class="text-xs font-medium" :class="questionCount == 50 ? 'text-blue-600' : 'text-gray-500'">Câu</div>
                                </div>
                                <div x-show="questionCount == 50" class="absolute -top-2 -right-2 w-6 h-6 bg-blue-500 text-white rounded-full flex items-center justify-center shadow-[0_8px_15px_rgba(0,0,0,0.5)]">✓</div>
                            </label>
                            <label class="cursor-pointer group relative">
                                <input type="radio" x-model="questionCount" value="100" class="hidden">
                                <div class="p-5 rounded-2xl border-2 transition-all duration-200 text-center h-full"
                                     :class="questionCount == 100 ? 'border-blue-500 bg-blue-50 shadow-[0_8px_15px_rgba(0,0,0,0.5)]' : 'border-gray-100 bg-gray-50 hover:border-blue-200 hover:bg-white'">
                                    <div class="text-2xl font-bold mb-1" :class="questionCount == 100 ? 'text-blue-800' : 'text-gray-700'">100</div>
                                    <div class="text-xs font-medium" :class="questionCount == 100 ? 'text-blue-600' : 'text-gray-500'">Câu</div>
                                </div>
                                <div x-show="questionCount == 100" class="absolute -top-2 -right-2 w-6 h-6 bg-blue-500 text-white rounded-full flex items-center justify-center shadow-[0_8px_15px_rgba(0,0,0,0.5)]">✓</div>
                            </label>
                        </div>
                    </div>

                    <h3 class="text-sm font-bold text-gray-500 uppercase tracking-widest mb-4">Chọn dạng câu hỏi luyện tập</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        
                        {{-- Dạng 1: Anh → Việt --}}
                        <label class="cursor-pointer group relative">
                            <input type="radio" x-model="exerciseSessionType" value="fill" class="hidden" @change="useAiScoring = false; exerciseFormat = 'fill'">
                            <div class="p-5 rounded-2xl border-2 transition-all duration-200 flex items-center gap-4 h-full"
                                 :class="exerciseSessionType === 'fill' ? 'border-blue-500 bg-blue-50 shadow-[0_8px_15px_rgba(0,0,0,0.5)]' : 'border-gray-100 bg-gray-50 hover:border-blue-200 hover:bg-white'">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center text-base font-black flex-shrink-0"
                                     :class="exerciseSessionType === 'fill' ? 'bg-blue-200 text-blue-800' : 'bg-white shadow-[0_8px_15px_rgba(0,0,0,0.5)] text-gray-600'">✏️</div>
                                <div>
                                    <div class="font-bold text-sm" :class="exerciseSessionType === 'fill' ? 'text-blue-800' : 'text-gray-700'">Điền từ</div>
                                    <div class="text-xs mt-0.5" :class="exerciseSessionType === 'fill' ? 'text-blue-600' : 'text-gray-400'">Nhập từ tiếng Anh chính xác</div>
                                </div>
                            </div>
                            <div x-show="exerciseSessionType === 'fill'" class="absolute -top-2 -right-2 w-6 h-6 bg-blue-500 text-white rounded-full flex items-center justify-center text-xs shadow-[0_8px_15px_rgba(0,0,0,0.5)]">✓</div>
                        </label>

                        {{-- Dạng 2: Việt → Anh --}}
                        <label class="cursor-pointer group relative">
                            <input type="radio" x-model="exerciseSessionType" value="mcq" class="hidden" @change="exerciseFormat = 'mcq'">
                            <div class="p-5 rounded-2xl border-2 transition-all duration-200 flex items-center gap-4 h-full"
                                 :class="exerciseSessionType === 'mcq' ? 'border-blue-500 bg-blue-50 shadow-[0_8px_15px_rgba(0,0,0,0.5)]' : 'border-gray-100 bg-gray-50 hover:border-blue-200 hover:bg-white'">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center text-xs font-black flex-shrink-0"
                                     :class="exerciseSessionType === 'mcq' ? 'bg-green-200 text-green-800' : 'bg-white shadow-[0_8px_15px_rgba(0,0,0,0.5)] text-gray-600'">🎯</div>
                                <div>
                                    <div class="font-bold text-sm" :class="exerciseSessionType === 'mcq' ? 'text-blue-800' : 'text-gray-700'">Trắc nghiệm</div>
                                    <div class="text-xs mt-0.5" :class="exerciseSessionType === 'mcq' ? 'text-blue-600' : 'text-gray-400'">Chọn đáp án đúng trong 4 lựa chọn</div>
                                </div>
                            </div>
                            <div x-show="exerciseSessionType === 'mcq'" class="absolute -top-2 -right-2 w-6 h-6 bg-blue-500 text-white rounded-full flex items-center justify-center text-xs shadow-[0_8px_15px_rgba(0,0,0,0.5)]">✓</div>
                        </label>
                    </div>

                    {{-- Chọn giọng đọc và AI chấm --}}
                    <div class="mt-6 mb-6 flex flex-col gap-4 sm:flex-row sm:items-end">
                        <div class="flex-1">
                            <h3 class="text-sm font-bold text-gray-500 uppercase tracking-widest mb-4">🎤 Giọng đọc</h3>
                            <select @change="changeSpeechVoice($event.target.value)"
                                    class="w-full p-4 bg-gray-50 border-2 border-gray-100 rounded-2xl text-gray-700 font-medium focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-50 transition-all outline-none appearance-none cursor-pointer">
                                <option value="">Giọng mặc định</option>
                                <template x-for="voice in speechAvailableVoices" :key="voice.name">
                                    <option :value="voice.name" 
                                            :selected="speechVoice?.name === voice.name"
                                            x-text="voice.name"></option>
                                </template>
                            </select>
                        </div>
                        <div x-show="!hasPendingExercise && exerciseFormat === 'fill'" x-transition class="sm:w-auto">
                            <label class="flex items-center gap-3 p-4 bg-purple-50 border border-purple-200 rounded-2xl cursor-pointer hover:bg-purple-100 transition-colors">
                                <input type="checkbox" x-model="useAiScoring" class="w-5 h-5 text-purple-600 border-purple-300 rounded focus:ring-purple-500">
                                <div class="flex items-center gap-2">
                                    <span class="text-lg">🧠</span>
                                    <div>
                                        <span class="font-bold text-purple-800 text-sm">Bật AI chấm điểm linh hoạt</span>
                                        <p class="text-xs text-purple-600 mt-0.5">Sử dụng AI để chấp nhận câu trả lời gần đúng</p>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- 🔥 NÚT BẮT ĐẦU --}}
                <div class="mt-10 border-t border-gray-100 pt-8 flex flex-col items-center">
                    <button @click="handleStartOrResume(exerciseSessionType)" :disabled="exerciseIsLoading"
                            class="relative overflow-hidden group px-12 py-4 bg-gray-900 text-white rounded-2xl text-xl font-black shadow-[0_15px_30px_rgba(0,0,0,0.6)] hover:shadow-[0_20px_40px_rgba(0,0,0,0.7)] hover:-translate-y-1 transition-all duration-300 disabled:opacity-70 disabled:hover:translate-y-0 w-full sm:w-auto min-w-[300px]">
                        <div class="absolute inset-0 bg-gradient-to-r from-blue-500 to-indigo-500 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="relative z-10 flex items-center justify-center gap-3">
                            <span x-show="!exerciseIsLoading">
                                <span x-show="hasPendingExercise">▶ TIẾP TỤC BÀI TẬP</span>
                                <span x-show="!hasPendingExercise">🚀 BẮT ĐẦU NGAY</span>
                            </span>
                            <span x-show="exerciseIsLoading" class="flex items-center gap-2">
                                <div class="w-5 h-5 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
                                ĐANG TẠO BÀI TẬP...
                            </span>
                        </div>
                    </button>
                    
                    <button @click="loadHistory()" class="mt-4 text-gray-400 hover:text-blue-600 font-medium text-sm transition-colors flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Xem lịch sử luyện tập
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>