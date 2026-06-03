{{-- ══════════════════════════════════════════
     STEP: writing-options
     Luyện Viết - Chọn chế độ, chủ đề, bài học
══════════════════════════════════════════ --}}
<template x-if="currentStep === 'writing-options'">
    <div class="max-w-[calc(100%-3cm)] mx-auto w-full animate-fade-in-up">
        
        {{-- ==================== BOX 1: HEADER ==================== --}}
        <div class="flex justify-between items-center mb-3 bg-[#1e293b] border border-slate-700/50 rounded-xl p-4 shadow-lg">
            <div>
                <h2 class="text-2xl font-bold text-white tracking-tight flex items-center gap-2">
                    <span>✍️</span> Luyện Viết
                </h2>
                <p class="text-xs text-slate-300 mt-0.5">Chọn chế độ luyện viết và bắt đầu</p>
            </div>
            <button @click="currentStep = 'options'"
                    class="flex items-center gap-1.5 text-xs font-bold text-white/80 hover:text-white bg-white/10 hover:bg-white/20 px-3.5 py-1.5 rounded-lg transition-all border border-white/10">
                ✕ Đóng
            </button>
        </div>

        {{-- ==================== BOX 2: TAB CHẾ ĐỘ ==================== --}}
        <div class="bg-[#1e293b] border border-slate-700/50 rounded-xl p-4 shadow-lg mb-3">
            <div class="flex gap-2">
                <button @click="writingType = 'listening'; writingSelectedLessonId = null"
                        class="flex-1 flex items-center justify-center gap-2 px-4 py-3 rounded-xl font-bold text-sm transition-all duration-200"
                        :class="writingType === 'listening' ? 'bg-gradient-to-r from-teal-700 to-teal-800 text-white shadow-lg' : 'bg-[#0f172a] text-slate-300 hover:bg-slate-800'">
                    <span>📚</span> Từ bài nghe
                </button>
                <button @click="writingType = 'free'"
                        class="flex-1 flex items-center justify-center gap-2 px-4 py-3 rounded-xl font-bold text-sm transition-all duration-200"
                        :class="writingType === 'free' ? 'bg-gradient-to-r from-teal-700 to-teal-800 text-white shadow-lg' : 'bg-[#0f172a] text-slate-300 hover:bg-slate-800'">
                    <span>✏️</span> Tự do + AI
                </button>
            </div>
        </div>

        {{-- ==================== TAB 1: TỪ BÀI NGHE ==================== --}}
        <div x-show="writingType === 'listening'" class="space-y-3 animate-fade-in-up">
            
            {{-- BOX: Chọn chủ đề --}}
            <div class="bg-[#1e293b] border border-slate-700/50 rounded-xl p-4 shadow-lg">
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Chọn chủ đề</label>
                <select x-model="writingSelectedTopicId" 
                        @change="loadWritingLessons(writingSelectedTopicId)"
                        class="w-full px-4 py-3 border border-slate-700 rounded-xl text-sm bg-[#0f172a] font-semibold text-slate-200 outline-none focus:ring-2 focus:ring-teal-500">
                    <option value="">-- Tất cả chủ đề --</option>
                    <template x-for="topic in writingTopics" :key="topic.id">
                        <option :value="topic.id" x-text="topic.name"></option>
                    </template>
                </select>
                
                <button @click="loadWritingLessons()" class="mt-2 text-xs text-teal-400 hover:text-teal-300 font-semibold">
                    ↩️ Tải tất cả bài học
                </button>
            </div>

            {{-- BOX: Chọn bài học --}}
            <div class="bg-[#1e293b] border border-slate-700/50 rounded-xl p-4 shadow-lg">
                <div class="flex justify-between items-center mb-2">
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider">Chọn bài học</label>
                    <span class="text-xs text-slate-500" x-text="writingLessons.length + ' bài'"></span>
                </div>

                <div x-show="writingLoading" class="flex justify-center py-6">
                    <div class="w-8 h-8 border-3 border-teal-500/30 border-t-teal-500 rounded-full animate-spin"></div>
                </div>

                <div x-show="!writingLoading && writingLessons.length === 0" class="text-center py-6 bg-[#0f172a] rounded-xl border border-dashed border-slate-600">
                    <div class="text-3xl mb-2">📭</div>
                    <p class="text-slate-400 text-sm font-semibold">Không có bài học nào.</p>
                    <p class="text-slate-500 text-xs mt-1">Hãy tạo bài học trong mục Luyện nghe trước.</p>
                </div>

                <div x-show="!writingLoading && writingLessons.length > 0" class="space-y-2 max-h-64 overflow-y-auto pr-1">
                    <template x-for="lesson in writingLessons" :key="lesson.id">
                        <div @click="writingSelectedLessonId = lesson.id"
                             class="flex items-center gap-3 px-4 py-3 rounded-xl cursor-pointer transition-all border"
                             :class="writingSelectedLessonId === lesson.id 
                                 ? 'bg-teal-900/30 text-teal-300 border-teal-500 shadow-lg' 
                                 : 'bg-[#0f172a] text-slate-300 border-slate-600 hover:bg-slate-800 hover:border-slate-500'">
                            <div class="flex-1 min-w-0">
                                <p class="font-bold text-sm truncate" x-text="lesson.title"></p>
                                <p class="text-xs text-slate-500 mt-0.5" x-text="lesson.topic_name + ' · ' + lesson.created_at"></p>
                            </div>
                            <span class="text-xs text-slate-400 shrink-0" x-text="lesson.content_preview ? lesson.content_preview.substring(0, 30) + '...' : ''"></span>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Nút bắt đầu --}}
            <button @click="startWritingListening()" 
                    :disabled="!writingSelectedLessonId"
                    class="w-full py-3.5 rounded-xl font-bold text-sm transition-all shadow-lg flex items-center justify-center gap-2"
                    :class="writingSelectedLessonId 
                        ? 'bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white cursor-pointer' 
                        : 'bg-slate-700 text-slate-400 cursor-not-allowed'">
                <span x-show="!writingLoading">▶️ Bắt đầu Luyện Viết</span>
                <span x-show="writingLoading" class="flex items-center gap-2">
                    <div class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
                    Đang tải...
                </span>
            </button>
        </div>

        {{-- ==================== TAB 2: TỰ DO + AI ==================== --}}
        <div x-show="writingType === 'free'" class="space-y-3 animate-fade-in-up">
            
            {{-- BOX: Chọn chủ đề --}}
            <div class="bg-[#1e293b] border border-slate-700/50 rounded-xl p-4 shadow-lg">
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Chọn chủ đề (tùy chọn)</label>
                <div class="flex gap-2">
                    <select x-model="writingSelectedTopicId" 
                            class="flex-1 px-4 py-3 border border-slate-700 rounded-xl text-sm bg-[#0f172a] font-semibold text-slate-200 outline-none focus:ring-2 focus:ring-teal-500">
                        <option value="">-- Không chọn chủ đề --</option>
                        <template x-for="topic in writingTopics" :key="topic.id">
                            <option :value="topic.id" x-text="topic.name"></option>
                        </template>
                    </select>
                    <input type="text" x-model="writingNewTopicName" 
                           placeholder="Tên chủ đề mới..."
                           class="px-3 py-2 text-sm bg-[#0f172a] text-white border border-slate-600 rounded-xl outline-none focus:ring-2 focus:ring-teal-500 w-40">
                    <button @click="createWritingTopic()" 
                            class="px-3 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-bold transition-all">
                        ➕
                    </button>
                </div>
            </div>

            {{-- BOX: Nhập đoạn văn --}}
            <div class="bg-[#1e293b] border border-slate-700/50 rounded-xl p-4 shadow-lg">
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Nhập đoạn văn</label>
                <textarea x-model="writingFreeText" 
                          rows="8"
                          placeholder="Nhập đoạn văn tiếng Anh của bạn vào đây. Hệ thống sẽ tự động chọn từ để ẩn và tạo bài luyện viết cho bạn..."
                          class="w-full px-4 py-3 border border-slate-700 rounded-xl text-sm bg-[#0f172a] font-semibold text-slate-200 outline-none focus:ring-2 focus:ring-teal-500 placeholder-slate-500 resize-none"></textarea>
                <p class="text-xs text-slate-500 mt-1" x-text="writingFreeText.length + ' ký tự'"></p>
            </div>

            {{-- Nút bắt đầu --}}
            <button @click="startWritingFree()" 
                    :disabled="writingFreeText.length < 10"
                    class="w-full py-3.5 rounded-xl font-bold text-sm transition-all shadow-lg flex items-center justify-center gap-2"
                    :class="writingFreeText.length >= 10 
                        ? 'bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white cursor-pointer' 
                        : 'bg-slate-700 text-slate-400 cursor-not-allowed'">
                <span x-show="!writingLoading">🚀 Bắt đầu với AI</span>
                <span x-show="writingLoading" class="flex items-center gap-2">
                    <div class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
                    Đang xử lý...
                </span>
            </button>
        </div>

        {{-- Link đến lịch sử --}}
        <div class="mt-4 text-center">
            <button @click="loadWritingHistory(); writingStep = 'history'; currentStep = 'writing-history'"
                    class="text-sm text-teal-400 hover:text-teal-300 font-semibold transition-colors">
                📋 Xem lịch sử luyện viết →
            </button>
        </div>

    </div>
</template>