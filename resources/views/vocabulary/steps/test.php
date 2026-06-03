{{-- ══════════════════════════════════════════
     STEP: exercise-history
     Lịch sử các lần làm bài
══════════════════════════════════════════ --}}
<template x-if="currentStep === 'exercise-history'">
    <div class="w-full mt-8">
        <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-[40px] shadow-2xl border-4 border-purple-200 p-8">

            {{-- Header --}}
            <div class="flex justify-between items-center mb-6 flex-wrap gap-4">
                <h2 class="text-4xl font-black text-purple-600">📜 LỊCH SỬ LUYỆN TẬP</h2>
                <div class="flex gap-3">
                    <button @click="confirmClearHistory()"
                            class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-xl font-bold transition flex items-center gap-2">
                        🗑️ Xóa tất cả lịch sử
                    </button>
                    <button @click="closeExerciseHistory()"
                            class="text-purple-400 hover:text-purple-600 text-2xl font-bold">
                        ✕ Đóng
                    </button>
                </div>
            </div>

            {{-- Loading --}}
            <div x-show="exerciseHistoryIsLoading" class="text-center py-12">
                <div class="text-5xl mb-4">⏳</div>
                <p class="text-2xl text-purple-400">Đang tải lịch sử...</p>
            </div>

            {{-- Empty --}}
            <div x-show="!exerciseHistoryIsLoading && exerciseHistory.length === 0" class="text-center py-12">
                <div class="text-6xl mb-4">📭</div>
                <p class="text-2xl text-gray-400">Chưa có lịch sử làm bài nào</p>
            </div>

            {{-- Danh sách session --}}
            <div x-show="!exerciseHistoryIsLoading && exerciseHistory.length > 0" class="space-y-4">
                <template x-for="session in exerciseHistory" :key="session.id">
                    <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition cursor-pointer"
                         @click="viewExerciseDetail(session.id)">
                        <div class="flex justify-between items-center flex-wrap gap-4">
                            <div>
                                <div class="text-lg font-bold">
                                    <span x-show="session.direction === 1">🇬🇧 → 🇻🇳</span>
                                    <span x-show="session.direction === 2">🇻🇳 → 🇬🇧</span>
                                    
                                    {{-- 🆕 ICON PHÂN BIỆT LOẠI BÀI TẬP --}}
                                    <span x-show="session.session_type === 'fill'" 
                                          class="ml-3 text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded-full">
                                        📝 Điền từ
                                    </span>
                                    <span x-show="session.session_type === 'mcq'" 
                                          class="ml-3 text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full">
                                        ✅ Trắc nghiệm
                                    </span>
                                    
                                    {{-- Chế độ chấm điểm --}}
                                    <span class="ml-3 text-sm px-2 py-1 rounded-full"
                                          :class="session.scoring_mode === 'A' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700'"
                                          x-text="session.scoring_mode === 'A' ? 'Chế độ A' : 'Chế độ C'">
                                    </span>
                                </div>
                                <div class="text-sm text-gray-500 mt-1">
                                    📅 <span x-text="new Date(session.started_at).toLocaleString('vi-VN')"></span>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-2xl font-bold text-green-600"
                                     x-text="`${session.correct_count}/${session.total_questions}`">
                                </div>
                                <div class="text-sm text-gray-500">⭐ <span x-text="session.score_points"></span> điểm</div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

        </div>
    </div>
</template>