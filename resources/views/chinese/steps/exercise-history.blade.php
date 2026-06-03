{{-- ══════════════════════════════════════════
     STEP: exercise-history (CHINESE)
     Lịch sử các lần làm bài Tiếng Trung
══════════════════════════════════════════ --}}
<style>
    .exercise-options-header {
        background: #172030 !important;
        border-color: rgba(248, 113, 113, 0.6) !important;
        border-width: 1px !important;
        border-style: solid !important;
        border-radius: 1rem !important;
        box-shadow: 0 10px 40px rgba(0,0,0,0.3) !important;
    }
    .history-session-item {
        background: #1e293b !important;
        border-color: rgba(248, 113, 113, 0.4) !important;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2) !important;
    }
    .history-session-item:hover {
        border-color: rgba(248, 113, 113, 0.8) !important;
        background: #2d3a4f !important;
        box-shadow: 0 8px 25px rgba(0,0,0,0.3) !important;
        transform: translateY(-2px);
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
<template x-if="currentStep === 'exercise-history'">
    <div class="w-full mx-auto mt-0.5 p-2 md:p-3 animate-fade-in-up h-full flex flex-col" x-data="{ historyFilter: 'all', scoringFilter: 'all' }" x-cloak>

        {{-- Header Box --}}
        <div class="exercise-options-header mb-4 p-5 md:p-6">
            <div class="flex justify-between items-center flex-wrap gap-4 mb-5">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-orange-500 text-white rounded-2xl flex items-center justify-center text-2xl shadow-lg">📜</div>
                    <h2 class="text-2xl md:text-3xl font-bold text-gray-100 tracking-tight">Lịch Sử Luyện Tập</h2>
                </div>
                <div class="flex items-center gap-3">
                    <button @click="clearHistory(historyFilter)"
                            class="flex items-center gap-2 bg-red-900/30 hover:bg-red-900/50 text-red-300 px-5 py-2.5 rounded-2xl text-sm font-semibold border border-red-700 transition-all hover:shadow-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Xóa lịch sử
                    </button>
                    <button @click="currentStep = 'options'"
                            class="bg-gray-800 text-gray-200 hover:bg-gray-700 px-6 py-2.5 rounded-2xl text-sm font-semibold transition-colors border border-gray-600 hover:shadow-lg">
                        ✕ Đóng
                    </button>
                </div>
            </div>

            {{-- Bộ lọc --}}
            <div class="flex flex-wrap gap-2 items-center">
                <div class="flex gap-1.5 p-1 bg-gray-800/80 rounded-xl text-xs">
                    <button @click="scoringFilter = 'all'"
                            class="px-3 py-1.5 rounded-lg font-semibold transition-all duration-200"
                            :class="scoringFilter === 'all' ? 'bg-gradient-to-r from-red-500 to-orange-500 text-white shadow-md' : 'text-gray-400 hover:text-gray-200'">Tất cả</button>
                    <button @click="scoringFilter = 'MCQ'"
                            class="px-3 py-1.5 rounded-lg font-semibold transition-all duration-200"
                            :class="scoringFilter === 'MCQ' ? 'bg-gradient-to-r from-red-500 to-orange-500 text-white shadow-md' : 'text-gray-400 hover:text-gray-200'">✅ Trắc nghiệm</button>
                    <button @click="scoringFilter = 'FILL'"
                            class="px-3 py-1.5 rounded-lg font-semibold transition-all duration-200"
                            :class="scoringFilter === 'FILL' ? 'bg-gradient-to-r from-red-500 to-orange-500 text-white shadow-md' : 'text-gray-400 hover:text-gray-200'">📝 Điền từ</button>
                </div>
                <div class="flex flex-wrap gap-1.5">
                    <button @click="historyFilter = 'all'"
                            class="px-3 py-1.5 rounded-xl text-xs font-semibold transition-all duration-200 border"
                            :class="historyFilter === 'all' ? 'bg-gradient-to-r from-red-500 to-orange-500 text-white border-transparent shadow-md' : 'bg-gray-800/80 text-gray-400 border-gray-600 hover:border-red-600 hover:text-red-300'">Tất cả</button>
                    <button @click="historyFilter = 'hanzi_meaning'"
                            class="px-3 py-1.5 rounded-xl text-xs font-semibold transition-all duration-200 border whitespace-nowrap"
                            :class="historyFilter === 'hanzi_meaning' ? 'bg-gradient-to-r from-red-500 to-orange-500 text-white border-transparent shadow-md' : 'bg-gray-800/80 text-gray-400 border-gray-600 hover:border-red-600 hover:text-red-300'"><span class="font-serif">汉</span>→Nghĩa</button>
                    <button @click="historyFilter = 'meaning_hanzi'"
                            class="px-3 py-1.5 rounded-xl text-xs font-semibold transition-all duration-200 border whitespace-nowrap"
                            :class="historyFilter === 'meaning_hanzi' ? 'bg-gradient-to-r from-red-500 to-orange-500 text-white border-transparent shadow-md' : 'bg-gray-800/80 text-gray-400 border-gray-600 hover:border-red-600 hover:text-red-300'">Vi→<span class="font-serif">汉</span></button>
                    <button @click="historyFilter = 'pinyin_hanzi'"
                            class="px-3 py-1.5 rounded-xl text-xs font-semibold transition-all duration-200 border whitespace-nowrap"
                            :class="historyFilter === 'pinyin_hanzi' ? 'bg-gradient-to-r from-red-500 to-orange-500 text-white border-transparent shadow-md' : 'bg-gray-800/80 text-gray-400 border-gray-600 hover:border-red-600 hover:text-red-300'">Pi→<span class="font-serif">汉</span></button>
                    <button @click="historyFilter = 'hanzi_pinyin'"
                            class="px-3 py-1.5 rounded-xl text-xs font-semibold transition-all duration-200 border whitespace-nowrap"
                            :class="historyFilter === 'hanzi_pinyin' ? 'bg-gradient-to-r from-red-500 to-orange-500 text-white border-transparent shadow-md' : 'bg-gray-800/80 text-gray-400 border-gray-600 hover:border-red-600 hover:text-red-300'"><span class="font-serif">汉</span>→Pi</button>
                    <button @click="historyFilter = 'tone'"
                            class="px-3 py-1.5 rounded-xl text-xs font-semibold transition-all duration-200 border whitespace-nowrap"
                            :class="historyFilter === 'tone' ? 'bg-gradient-to-r from-red-500 to-orange-500 text-white border-transparent shadow-md' : 'bg-gray-800/80 text-gray-400 border-gray-600 hover:border-red-600 hover:text-red-300'">Thanh điệu</button>
                    <button @click="historyFilter = 'radical'"
                            class="px-3 py-1.5 rounded-xl text-xs font-semibold transition-all duration-200 border whitespace-nowrap"
                            :class="historyFilter === 'radical' ? 'bg-gradient-to-r from-red-500 to-orange-500 text-white border-transparent shadow-md' : 'bg-gray-800/80 text-gray-400 border-gray-600 hover:border-red-600 hover:text-red-300'"><span class="font-serif">木</span> Bộ thủ</button>
                </div>
            </div>
        </div>

        {{-- List (không có khung ngoài) --}}
        <div class="p-0">

            {{-- Loading --}}
            <div x-show="historyLoading" class="flex flex-col items-center justify-center h-56">
                <div class="w-12 h-12 border-4 border-red-700/30 border-t-red-500 rounded-full animate-spin mb-5"></div>
                <p class="text-red-300 font-semibold text-lg">Đang tải lịch sử...</p>
            </div>

            {{-- Empty --}}
            <div x-show="!historyLoading && historyList.filter(item => (historyFilter === 'all' || item.session_type === historyFilter) && (scoringFilter === 'all' || item.scoring_mode === scoringFilter)).length === 0"
                 class="flex flex-col items-center justify-center h-56 text-center">
                <div class="w-20 h-20 bg-gray-800 rounded-full flex items-center justify-center text-5xl mb-5">📭</div>
                <p class="text-gray-400 font-medium text-lg">Chưa có lịch sử cho bộ lọc đã chọn</p>
            </div>

            {{-- Danh sách session --}}
            <div x-show="!historyLoading && historyList.length > 0" class="space-y-4 max-h-[62vh] overflow-y-auto custom-scrollbar">
                <template x-for="session in historyList.filter(item => (historyFilter === 'all' || item.session_type === historyFilter) && (scoringFilter === 'all' || item.scoring_mode === scoringFilter))" :key="session.id">
                    <div class="history-session-item rounded-2xl border-2 transition-all duration-300 group p-5 md:p-6 relative"
                         :class="loadingDetailSessionId === session.id ? 'opacity-60 pointer-events-none' : ''">
                        <div class="flex items-center gap-5 flex-wrap">

                            {{-- Score Badge --}}
                            <div class="w-16 h-16 rounded-2xl flex flex-col items-center justify-center flex-shrink-0 shadow-lg border-2"
                                 :class="session.correct_count / session.total_questions >= 0.8 ? 'bg-emerald-900/30 border-emerald-500' : session.correct_count / session.total_questions >= 0.5 ? 'bg-amber-900/30 border-amber-500' : 'bg-red-900/30 border-red-500'">
                                <template x-if="loadingDetailSessionId !== session.id">
                                    <span class="text-base font-black leading-none"
                                          :class="session.correct_count / session.total_questions >= 0.8 ? 'text-emerald-300' : session.correct_count / session.total_questions >= 0.5 ? 'text-amber-300' : 'text-red-300'"
                                          x-text="Math.round(session.correct_count / session.total_questions * 100) + '%'"></span>
                                </template>
                                <template x-if="loadingDetailSessionId === session.id">
                                    <div class="w-8 h-8 border-3 border-white/30 border-t-white rounded-full animate-spin"></div>
                                </template>
                            </div>

                            {{-- Info chính --}}
                            <div class="flex-1 cursor-pointer min-w-0" @click="viewHistoryDetail(session.id)">
                                <div class="flex items-center gap-3 flex-wrap mb-2">
                                    <span class="font-bold text-gray-100 text-base"
                                          x-text="session.session_type === 'hanzi_meaning' ? '汉 → Nghĩa' :
                                                   session.session_type === 'meaning_hanzi' ? 'Vi → 汉' :
                                                   session.session_type === 'pinyin_hanzi' ? 'Pi → 汉' :
                                                   session.session_type === 'hanzi_pinyin' ? '汉 → Pi' :
                                                   session.session_type === 'tone' ? 'Thanh điệu' : 'Bộ thủ'"></span>
                                    <span x-show="session.scoring_mode === 'MCQ'"
                                          class="text-xs bg-slate-900 text-gray-200 px-3 py-1 rounded-full font-semibold border border-slate-600">Trắc nghiệm</span>
                                    <span x-show="session.scoring_mode === 'FILL'"
                                          class="text-xs bg-slate-900 text-gray-200 px-3 py-1 rounded-full font-semibold border border-slate-600">Điền từ</span>
                                </div>
                                <div class="flex items-center gap-4 text-base text-gray-400">
                                    <span class="font-semibold text-gray-200" x-text="`${session.correct_count}/${session.total_questions} câu đúng`"></span>
                                    <span class="text-gray-500">·</span>
                                    <span class="text-amber-400">⭐ <span x-text="session.score_points"></span> điểm</span>
                                    <span class="text-gray-500">·</span>
                                    <span x-text="new Date(session.finished_at).toLocaleString('vi-VN')"></span>
                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="flex items-center gap-3 flex-shrink-0">
                                <button x-show="session.has_versions && loadingDetailSessionId !== session.id"
                                        @click.stop="showVersions(session.id)"
                                        class="p-3 text-purple-400 hover:bg-purple-900/30 rounded-xl transition-all duration-300 border border-purple-700/50 hover:shadow-lg"
                                        title="Xem phiên bản">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                </button>
                                <button x-show="loadingDetailSessionId !== session.id"
                                        @click.stop="redoFromHistory(session)"
                                        class="p-3 text-indigo-400 hover:bg-indigo-900/30 rounded-xl transition-all duration-300 border border-indigo-700/50 hover:shadow-lg"
                                        title="Làm lại">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                </button>
                                <button x-show="loadingDetailSessionId !== session.id"
                                        @click.stop="viewHistoryDetail(session.id)"
                                        class="p-3 text-gray-400 hover:bg-gray-800 rounded-xl transition-all duration-300 border border-gray-600 hover:shadow-lg"
                                        title="Xem chi tiết">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</template>

{{-- MODAL HIỂN THỊ CÁC PHIÊN BẢN --}}
<div x-show="showVersionsModal"
     class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50"
     x-cloak
     @click.away="closeVersionsModal()">
    <div class="bg-white rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.6)] border border-gray-200 p-6 max-w-md w-full mx-4 animate-fade-in-up">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-xl font-bold text-gray-800">📜 Các phiên bản làm lại</h3>
            <button @click="closeVersionsModal()" class="text-gray-400 hover:text-gray-600 transition-colors p-2 hover:bg-gray-100 rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="space-y-3 max-h-80 overflow-y-auto">
            <template x-for="ver in versionsList" :key="ver.id">
                <div @click="viewHistoryDetail(ver.id)"
                     class="p-4 border border-gray-200 rounded-2xl cursor-pointer hover:bg-gray-50 hover:border-gray-300 transition-all duration-300 flex justify-between items-center hover:shadow-md">
                    <div>
                        <span x-show="ver.is_original" class="text-emerald-700 font-bold text-base">✅ Bản gốc</span>
                        <span x-show="!ver.is_original" class="text-red-700 font-semibold text-base">
                            🔄 Làm lại #<span x-text="ver.version - 1"></span>
                        </span>
                        <div class="text-sm text-gray-500 mt-1" x-text="new Date(ver.started_at).toLocaleString('vi-VN')"></div>
                    </div>
                    <div class="text-right">
                        <div class="font-bold text-base text-gray-800" x-text="`${ver.correct_count}/${ver.total_questions}`"></div>
                        <div class="text-sm text-amber-600">⭐ <span x-text="ver.score_points"></span></div>
                    </div>
                </div>
            </template>
        </div>
        <button @click="closeVersionsModal()" class="mt-5 w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 rounded-2xl transition-colors text-base">
            Đóng
        </button>
    </div>
</div>
