{{-- MODAL LUYỆN NGHE & ĐỌC --}}
<div x-show="showListeningModal"
     x-cloak
     class="fixed inset-0 z-[1000] flex items-center justify-center p-4"
     style="background-color: rgba(0,0,0,0.7); backdrop-filter: blur(4px);"
     @click.away="closeListeningModal()">
    
    <div class="bg-white rounded-3xl shadow-[0_20px_50px_rgba(0,0,0,0.6)] w-full max-w-4xl h-[90vh] flex flex-col overflow-hidden">
        
        {{-- Header --}}
        <div class="flex justify-between items-center px-6 py-4 border-b bg-gradient-to-r from-teal-500 to-cyan-500">
            <div class="flex items-center gap-3">
                <span class="text-3xl">🎧</span>
                <h3 class="text-white font-bold text-xl">LUYỆN NGHE & ĐỌC</h3>
            </div>
            <button @click="closeListeningModal()"
                    class="text-white hover:text-gray-200 text-4xl leading-none">
                &times;
            </button>
        </div>
        
        {{-- Tab navigation --}}
        <div class="flex border-b bg-gray-50">
            <button @click="listeningStep = 'editor'"
                    class="px-6 py-3 font-semibold transition"
                    :class="listeningStep === 'editor' ? 'border-b-2 border-teal-500 text-teal-600' : 'text-gray-500'">
                📝 Soạn bài mới
            </button>
            <button @click="listeningStep = 'saved_lessons'; loadListeningLessons()"
                    class="px-6 py-3 font-semibold transition"
                    :class="listeningStep === 'saved_lessons' ? 'border-b-2 border-teal-500 text-teal-600' : 'text-gray-500'">
                📚 Bài đã lưu
            </button>
        </div>
        
        {{-- Nội dung --}}
        <div class="flex-1 overflow-y-auto p-6">
            
            {{-- Tab: Soạn bài mới --}}
            <div x-show="listeningStep === 'editor'" class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tiêu đề (tùy chọn)</label>
                    <input type="text" x-model="listeningTitle"
                           placeholder="Ví dụ: Bài luyện nghe 1 - The Benefits of Reading"
                           class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-teal-500">
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1 flex justify-between">
                        <span>📖 Nội dung đoạn văn</span>
                        <button @click="speakListeningContent()"
                                class="text-sm bg-blue-500 text-white px-3 py-1 rounded-full hover:bg-blue-600">
                            🔊 Đọc toàn bộ
                        </button>
                    </label>
                    <textarea x-model="listeningContent"
                              id="listening-text-content"
                              @mouseup="handleTextSelection()"
                              rows="8"
                              placeholder="Nhập hoặc dán đoạn văn tiếng Anh vào đây..."
                              class="w-full p-4 border border-gray-300 rounded-xl focus:ring-2 focus:ring-teal-500 font-mono text-base">
                    </textarea>
                    <p class="text-xs text-gray-400 mt-1">
                        💡 Bôi đen một từ hoặc cụm từ, sau đó nhấn "Ghi nghĩa" để thêm vào danh sách.
                    </p>
                </div>
                
                {{-- Danh sách từ đã ghi --}}
                <div x-show="listeningVocabularies.length > 0">
                    <h4 class="font-semibold text-gray-700 mb-2">📌 Từ đã ghi nghĩa:</h4>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="(vocab, idx) in listeningVocabularies" :key="idx">
                            <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm">
                                <span x-text="vocab.word"></span>
                                <span class="text-gray-500">→</span>
                                <span x-text="vocab.user_meaning"></span>
                            </span>
                        </template>
                    </div>
                </div>
                
                <div class="flex justify-end pt-4">
                    <button @click="saveListeningLesson()"
                            :disabled="listeningLoading || (!listeningTitle && !listeningContent)"
                            class="px-6 py-3 text-white rounded-xl font-bold transition-all duration-200 shadow-sm flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed"
                            :class="(listeningTitle || listeningContent) ? 'bg-red-500 hover:bg-red-600 hover:shadow-[0_4px_12px_rgba(0,0,0,0.45)]' : 'bg-emerald-500'">
                        <template x-if="!listeningLoading">
                            <span class="flex items-center gap-2">
                                <span x-show="!listeningTitle && !listeningContent">✓ Đã lưu</span>
                                <span x-show="listeningTitle || listeningContent">💾 Lưu bài học</span>
                            </span>
                        </template>
                        <template x-if="listeningLoading">
                            <span class="flex items-center gap-2">
                                <div class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
                                Đang lưu...
                            </span>
                        </template>
                    </button>
                </div>
            </div>
            
            {{-- Tab: Bài đã lưu --}}
            <div x-show="listeningStep === 'saved_lessons'" class="space-y-3">
                <div x-show="listeningLessons.length === 0" class="text-center py-12">
                    <div class="text-6xl mb-3">📭</div>
                    <p class="text-gray-500">Chưa có bài học nào. Hãy tạo bài mới!</p>
                </div>
                
                <template x-for="lesson in listeningLessons" :key="lesson.id">
                    <div class="bg-white border rounded-2xl p-4 shadow-sm hover:shadow-[0_4px_12px_rgba(0,0,0,0.45)] transition">
                        <div class="flex justify-between items-start">
                            <div class="flex-1 cursor-pointer" @click="viewListeningLesson(lesson.id)">
                                <h4 class="font-bold text-lg text-teal-700" x-text="lesson.title"></h4>
                                <p class="text-gray-500 text-sm mt-1" x-text="lesson.content_preview"></p>
                                <div class="flex gap-3 mt-2 text-xs text-gray-400">
                                    <span>📅 <span x-text="lesson.created_at"></span></span>
                                    <span>📖 <span x-text="lesson.word_count"></span> từ</span>
                                </div>
                            </div>
                            <button @click="deleteListeningLesson(lesson.id)"
                                    class="text-red-400 hover:text-red-600 text-xl px-2">
                                🗑️
                            </button>
                        </div>
                    </div>
                </template>
            </div>
            
            {{-- Tab: Xem bài học chi tiết --}}
            <div x-show="listeningStep === 'view_lesson' && listeningCurrentLesson" class="space-y-4">
                <div class="flex justify-between items-center">
                    <button @click="listeningStep = 'saved_lessons'"
                            class="text-teal-600 hover:text-teal-800">
                        ← Quay lại danh sách
                    </button>
                    <button @click="speakListeningContent()"
                            class="bg-blue-500 text-white px-4 py-2 rounded-full text-sm hover:bg-blue-600">
                        🔊 Đọc toàn bộ
                    </button>
                </div>
                
                <div class="bg-gray-50 rounded-2xl p-6">
                    <h3 class="text-2xl font-bold text-teal-700 mb-2" x-text="listeningCurrentLesson.title"></h3>
                    <div class="listening-content-view text-gray-700 leading-relaxed"
                         x-html="listeningCurrentLesson.content_html || listeningCurrentLesson.content">
                    </div>
                </div>
                
                {{-- Danh sách từ đã học --}}
                <div x-show="listeningCurrentLesson.word_meanings?.length > 0">
                    <h4 class="font-bold text-gray-700 mb-3">📚 Từ vựng đã ghi nhớ</h4>
                    <div class="space-y-2">
                        <template x-for="word in listeningCurrentLesson.word_meanings" :key="word.id">
                            <div class="bg-white border rounded-xl p-3 flex justify-between items-center">
                                <div>
                                    <span class="font-bold text-teal-700 text-lg" x-text="word.word"></span>
                                    <span class="text-gray-500 mx-2">→</span>
                                    <span class="text-gray-700" x-text="word.user_meaning"></span>
                                </div>
                                <div class="flex gap-2">
                                    <button @click="editWordMeaning(word.id, word.word, word.user_meaning)"
                                            class="text-blue-500 hover:text-blue-700">
                                        ✏️
                                    </button>
                                    <button @click="deleteWordMeaning(word.id)"
                                            class="text-red-500 hover:text-red-700">
                                        🗑️
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

{{-- Dialog nhập nghĩa --}}
<div x-show="showWordDialog"
     x-cloak
     class="fixed inset-0 z-[1001] flex items-center justify-center p-4"
     style="background-color: rgba(0,0,0,0.5);">
    <div class="bg-white rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.6)] max-w-md w-full p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-3">📝 Ghi nghĩa cho từ</h3>
        <div class="bg-gray-100 p-3 rounded-lg mb-4">
            <span class="font-mono text-lg font-bold text-teal-600" x-text="currentWord"></span>
        </div>
        <textarea x-model="wordMeaning"
                  rows="3"
                  placeholder="Nhập nghĩa của từ/cụm từ này..."
                  class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-teal-500 mb-4">
        </textarea>
        <div class="flex justify-end gap-3">
            <button @click="showWordDialog = false" class="px-4 py-2 bg-gray-200 rounded-lg">Hủy</button>
            <button @click="saveWordMeaning()" class="px-4 py-2 bg-teal-500 text-white rounded-lg">Lưu</button>
        </div>
    </div>
</div>

{{-- Dialog chỉnh sửa nghĩa --}}
<div x-show="showEditDialog"
     x-cloak
     class="fixed inset-0 z-[1001] flex items-center justify-center p-4"
     style="background-color: rgba(0,0,0,0.5);">
    <div class="bg-white rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.6)] max-w-md w-full p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-3">✏️ Sửa nghĩa</h3>
        <div class="bg-gray-100 p-3 rounded-lg mb-4">
            <span class="font-mono text-lg font-bold text-teal-600" x-text="editWordText"></span>
        </div>
        <textarea x-model="editWordMeaning"
                  rows="3"
                  class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-teal-500 mb-4">
        </textarea>
        <div class="flex justify-end gap-3">
            <button @click="showEditDialog = false" class="px-4 py-2 bg-gray-200 rounded-lg">Hủy</button>
            <button @click="saveEditMeaning()" class="px-4 py-2 bg-teal-500 text-white rounded-lg">Lưu</button>
        </div>
    </div>
</div>

<style>
    .listening-marked-word {
        background-color: #fef3c7;
        border-radius: 4px;
        padding: 0 2px;
        cursor: pointer;
        position: relative;
    }
    .listening-marked-word:hover {
        background-color: #fde68a;
    }
    .meaning-tooltip {
        display: inline-block;
        margin-left: 2px;
        font-size: 10px;
        cursor: help;
        opacity: 0.6;
    }
    .meaning-tooltip:hover {
        opacity: 1;
    }
    .listening-content-view p {
        margin-bottom: 1rem;
    }
</style>