{{-- ══════════════════════════════════════════
     STEP: writing-history
     Luyện Viết - Lịch sử bài làm
══════════════════════════════════════════ --}}
<template x-if="currentStep === 'writing-history'">
    <div class="max-w-[calc(100%-3cm)] mx-auto w-full animate-fade-in-up">

        {{-- ==================== BOX 1: HEADER ==================== --}}
        <div class="flex justify-between items-center mb-3 bg-[#1e293b] border border-slate-700/50 rounded-xl p-4 shadow-lg">
            <div>
                <h2 class="text-2xl font-bold text-white tracking-tight flex items-center gap-2">
                    <span>📋</span> Lịch Sử Luyện Viết
                </h2>
                <p class="text-xs text-slate-300 mt-0.5">Xem lại các bài luyện viết đã làm</p>
            </div>
            <button @click="goToWritingOptions()"
                    class="flex items-center gap-1.5 text-xs font-bold text-white/80 hover:text-white bg-white/10 hover:bg-white/20 px-3.5 py-1.5 rounded-lg transition-all border border-white/10">
                ✕ Đóng
            </button>
        </div>

        {{-- ==================== BOX 2: BỘ LỌC ==================== --}}
        <div class="bg-[#1e293b] border border-slate-700/50 rounded-xl p-4 shadow-lg mb-3">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Loại bài</label>
                    <select x-model="writingFilterType" @change="loadWritingHistory(writingFilterType, writingFilterTopicId)"
                            class="w-full px-3 py-2 border border-slate-700 rounded-lg text-xs bg-[#0f172a] font-semibold text-slate-200 outline-none focus:ring-2 focus:ring-teal-500">
                        <option value="">📋 Tất cả</option>
                        <option value="listening">📚 Từ bài nghe</option>
                        <option value="free">✏️ Tự do + AI</option>
                    </select>
                </div>
                <div class="flex-1">
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Chủ đề</label>
                    <select x-model="writingFilterTopicId" @change="loadWritingHistory(writingFilterType, writingFilterTopicId)"
                            class="w-full px-3 py-2 border border-slate-700 rounded-lg text-xs bg-[#0f172a] font-semibold text-slate-200 outline-none focus:ring-2 focus:ring-teal-500">
                        <option value="">📂 Tất cả chủ đề</option>
                        <template x-for="topic in writingTopics" :key="topic.id">
                            <option :value="topic.id" x-text="topic.name"></option>
                        </template>
                    </select>
                </div>
            </div>

            {{-- Nút xóa lịch sử theo bộ lọc --}}
            <div class="mt-3 flex justify-end">
                <button @click="clearWritingHistory()" :disabled="writingLoading"
                        class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition-all border border-red-700/50 bg-red-900/20 hover:bg-red-900/40 text-red-400 hover:text-red-300 disabled:opacity-50 disabled:cursor-not-allowed">
                    <span>🗑️</span>
                    <span x-text="'Xóa ' + (writingHistory.length > 0 ? '(' + writingHistory.length + ' bài)' : '')"></span>
                </button>
            </div>
        </div>

        {{-- ==================== BOX 3: DANH SÁCH LỊCH SỬ ==================== --}}
        <div class="bg-[#1e293b] border border-slate-700/50 rounded-xl p-4 shadow-lg">
            <div x-show="writingLoading" class="flex justify-center py-12">
                <div class="w-10 h-10 border-4 border-teal-500/30 border-t-teal-500 rounded-full animate-spin"></div>
            </div>

            <div x-show="!writingLoading && writingHistory.length === 0" 
                 class="text-center py-12 bg-[#0f172a] rounded-xl border border-dashed border-slate-600">
                <div class="text-5xl mb-3">📭</div>
                <p class="text-slate-400 text-base font-semibold">Chưa có bài luyện viết nào.</p>
                <button @click="goToWritingOptions()"
                        class="mt-3 px-5 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-sm font-bold transition-all shadow-lg">
                    ✍️ Bắt đầu luyện tập
                </button>
            </div>

            <div x-show="!writingLoading && writingHistory.length > 0" class="space-y-3">
                <template x-for="session in writingHistory" :key="session.id">
                    <div class="bg-[#0f172a] border border-slate-600 hover:border-teal-500 rounded-xl p-5 shadow-lg hover:shadow-xl transition-all duration-300 cursor-pointer"
                         @click="loadWritingSessionDetail(session.id)">
                        
                        {{-- Header card --}}
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="text-xs font-bold px-2.5 py-0.5 rounded-full"
                                          :class="session.type === 'listening' 
                                              ? 'bg-blue-900/30 text-blue-300 border border-blue-500/50' 
                                              : 'bg-purple-900/30 text-purple-300 border border-purple-500/50'"
                                          x-text="session.type_label"></span>
                                    <span class="text-xs text-slate-500" x-text="session.created_at"></span>
                                </div>
                                <p class="text-sm text-slate-400 truncate" x-text="session.topic_name"></p>
                            </div>
                            {{-- Điểm --}}
                            <div class="text-2xl font-black ml-3 shrink-0"
                                 :class="session.score >= 80 ? 'text-green-400' : (session.score >= 50 ? 'text-yellow-400' : 'text-red-400')"
                                 x-text="session.score !== null ? session.score + '%' : '--'"></div>
                        </div>

                        {{-- Thông tin chi tiết --}}
                        <div class="flex flex-wrap items-center gap-4 text-xs text-slate-500">
                            <span>📝 <span class="text-slate-300 font-semibold" x-text="session.total_blank"></span> từ</span>
                            <span>✅ Đúng: <span class="text-green-400 font-semibold" x-text="session.correct_blank"></span></span>
                            <span>❌ Sai: <span class="text-red-400 font-semibold" x-text="session.total_blank - session.correct_blank"></span></span>
                            <span x-text="session.status_label"></span>
                        </div>

                        {{-- Mini progress bar --}}
                        <div class="mt-3 w-full bg-slate-700 rounded-full h-1.5 overflow-hidden">
                            <div class="h-full rounded-full transition-all"
                                 :class="session.score >= 80 ? 'bg-green-500' : (session.score >= 50 ? 'bg-yellow-500' : 'bg-red-500')"
                                 :style="'width: ' + (session.score || 0) + '%'"></div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

    </div>
</template>