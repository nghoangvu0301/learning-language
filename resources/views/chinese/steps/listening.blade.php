{{-- ══════════════════════════════════════════
     STEP: listening (Chinese Listening & Reading)
     Luyện nghe & đọc Hán Ngữ - Tích hợp tab vào ô soạn thảo
══════════════════════════════════════════ --}}
<template x-if="currentStep === 'listening'">
    <div class="max-w-[calc(100%-3cm)] mx-auto w-full animate-fade-in-up">
        
        {{-- ==================== BOX 1: HEADER ==================== --}}
        <div class="flex justify-between items-center mb-3 bg-[#1e293b] border border-slate-700/50 rounded-xl p-4 shadow-lg">
            <div>
                <h2 class="text-2xl font-bold text-white tracking-tight flex items-center gap-2">
                    <span>🎧🇨🇳</span> Luyện Nghe & Đọc Hán Ngữ
                </h2>
                <p class="text-xs text-slate-300 mt-0.5">Bôi đen Hán tự để tra phiên âm Pinyin & nghĩa Việt</p>
            </div>
            <button @click="closeListeningModal()"
                    class="flex items-center gap-1.5 text-xs font-bold text-white/80 hover:text-white bg-white/10 hover:bg-white/20 px-3.5 py-1.5 rounded-lg transition-all border border-white/10">
                ✕ Đóng
            </button>
        </div>

        {{-- ==================== CHẾ ĐỘ: SOẠN THẢO ==================== --}}
        <div x-show="listeningStep === 'editor'" class="flex flex-col gap-3 animate-fade-in-up">
            
            {{-- ==================== BOX 2: TIÊU ĐỀ & CHỦ ĐỀ ==================== --}}
            <div class="bg-[#1e293b] border border-slate-700/50 rounded-xl p-4 shadow-lg">
                <div class="flex flex-col md:flex-row gap-4 items-center justify-between">
                    <div class="flex-1 w-full">
                        <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Tiêu đề bài học</label>
                        <input type="text" x-model="listeningTitle"
                               placeholder="Nhập tiêu đề cho bài nghe (ví dụ: 我的汉语老师)..."
                               @input="markCurrentTabAsDirty(); saveListeningStateToLocalStorage()"
                               class="w-full bg-transparent outline-none text-base font-bold text-white placeholder-slate-500 border-b border-slate-700 focus:border-rose-500 pb-1">
                    </div>
                    <div class="w-full md:w-64">
                        <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Chủ đề</label>
                        <select x-model="selectedTopicId" 
                                @change="markCurrentTabAsDirty(); saveListeningStateToLocalStorage()"
                                class="w-full px-3 py-2 border border-slate-700 rounded-lg text-xs bg-[#0f172a] font-semibold text-slate-200 outline-none focus:ring-2 focus:ring-rose-500">
                            <option value="">-- Chưa phân chủ đề --</option>
                            <template x-for="topic in listeningTopics" :key="topic.id">
                                <option :value="topic.id" x-text="topic.name" :selected="selectedTopicId == topic.id"></option>
                            </template>
                        </select>
                    </div>
                </div>
            </div>

            {{-- ==================== BOX 3: NÚT ĐIỀU KHIỂN ==================== --}}
            <div class="bg-[#1e293b] border border-slate-700/50 rounded-xl p-4 shadow-lg">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                    
                    {{-- Audio Control Panel --}}
                    <div class="flex items-center gap-2 bg-[#0f172a] p-1 rounded-lg border border-slate-700 shadow-lg flex-wrap">
                        <!-- Phát / Tạm dừng -->
                        <button @click="speakListeningContent()"
                                class="px-3.5 py-1.5 rounded-md transition-all duration-200 text-xs font-bold text-white flex items-center gap-1 shadow-lg"
                                :class="speechPlaying ? 'bg-amber-500 hover:bg-amber-600' : 'bg-rose-600 hover:bg-rose-700'"
                                :title="speechPlaying ? 'Tạm dừng' : 'Phát / Tiếp tục'">
                            <span x-show="!speechPlaying">▶️ Phát âm</span>
                            <span x-show="speechPlaying">⏸️ Tạm dừng</span>
                        </button>
                        
                        <!-- Dừng -->
                        <button @click="stopListeningContent()"
                                class="px-2 py-1.5 rounded-md bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-bold transition-all"
                                title="Dừng và đọc lại từ đầu">
                            ⏹️ Dừng
                        </button>
                        
                        <div class="h-4 w-px bg-slate-600"></div>

                        <!-- Slider tốc độ -->
                        <div class="flex items-center gap-1.5 px-1">
                            <span class="text-[10px]" title="Tốc độ">🐢</span>
                            <input type="range" 
                                   x-model="speechRate"
                                   @input="changeSpeechRate($event.target.value)"
                                   min="0.4" 
                                   max="1.6" 
                                   step="0.05"
                                   class="w-16 h-1 bg-slate-600 rounded-lg appearance-none cursor-pointer accent-rose-600">
                            <span class="text-[10px]" title="Tốc độ">🐇</span>
                            <span class="text-[11px] font-mono font-bold text-slate-300 w-8 text-right" x-text="speechRate.toFixed(2) + 'x'"></span>
                        </div>

                        <div class="h-4 w-px bg-slate-600"></div>

                        <!-- Lựa chọn giọng -->
                        <select @change="changeSpeechVoice($event.target.value)"
                                class="text-[11px] px-1.5 py-1 rounded border border-slate-600 bg-[#0f172a] font-semibold text-slate-200 outline-none max-w-[120px] truncate"
                                title="Chọn giọng đọc Trung Quốc">
                            <option value="">Giọng mặc định</option>
                            <template x-for="voice in speechAvailableVoices" :key="voice.name">
                                <option :value="voice.name" 
                                        :selected="speechVoice?.name === voice.name"
                                        x-text="voice.name"></option>
                            </template>
                        </select>
                    </div>

                    {{-- Nút xem Thư viện & Lưu bài --}}
                    <div class="flex items-center gap-2">
                        <button @click="listeningStep = 'library'; loadListeningLessons(); loadListeningTopics()"
                                class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-bold text-xs shadow-lg flex items-center gap-1.5 transition-all">
                            📚 Thư viện bài học
                        </button>
                        
                        <button @click="saveCurrentTab()"
                                :disabled="listeningSaving || !(listeningTabs.find(t => t.id === activeTabId)?.isDirty)"
                                class="px-5 py-2 rounded-lg font-bold transition-all duration-150 text-white text-xs shadow-lg flex items-center gap-1.5"
                                :class="(listeningTabs.find(t => t.id === activeTabId)?.isDirty) ? 'bg-red-500 hover:bg-red-600' : 'bg-emerald-500 hover:bg-emerald-600 opacity-80'">
                            <span x-show="!listeningSaving" class="flex items-center gap-1.5">
                                <span x-show="!(listeningTabs.find(t => t.id === activeTabId)?.isDirty)">✓ Đã lưu</span>
                                <span x-show="(listeningTabs.find(t => t.id === activeTabId)?.isDirty)">💾 Chưa lưu</span>
                            </span>
                            <span x-show="listeningSaving" class="flex items-center gap-1.5 justify-center">
                                <div class="w-3 h-3 border border-white/30 border-t-white rounded-full animate-spin"></div>
                                Đang lưu...
                            </span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- ==================== BOX 4: CỬA SỔ SOẠN THẢO & TABS ==================== --}}
            <div class="bg-white border border-slate-700/50 shadow-lg rounded-xl overflow-hidden flex flex-col">
                
                {{-- Thanh Tabs bản nháp --}}
                <div class="flex items-center gap-1 overflow-x-auto scrollbar-none border-b border-slate-200 bg-slate-50 px-4 py-2">
                    <template x-for="tab in listeningTabs" :key="tab.id">
                        <div class="group flex items-center gap-2 px-3 py-1 cursor-pointer rounded-md transition-all duration-150 text-xs font-bold border"
                             :class="activeTabId === tab.id 
                                 ? 'bg-white text-rose-700 border-slate-300 shadow-md' 
                                 : 'bg-transparent text-slate-500 border-transparent hover:text-slate-700 hover:bg-slate-100'"
                             @click="switchToTab(tab.id)">
                            <span x-text="tab.title ? (tab.title.length > 20 ? tab.title.substring(0, 20) + '...' : tab.title) : (tab.isNew ? '📝 Mới' : '📖 Bài mới')"></span>
                            <span x-show="tab.isDirty" class="w-1.5 h-1.5 bg-amber-500 rounded-full" title="Chưa lưu"></span>
                            <button @click.stop="closeTab(tab.id, $event)"
                                    class="text-slate-400 hover:text-red-500 transition-colors p-0.5 rounded ml-1">
                                ✕
                            </button>
                        </div>
                    </template>
                    
                    <button @click="createNewTab()"
                            class="p-1 text-rose-600 hover:bg-rose-50 rounded transition-all ml-2 text-xs font-bold flex items-center gap-0.5"
                            title="Thêm bài mới">
                        ➕ Thêm tab
                    </button>
                </div>

                {{-- Ô chứa văn bản --}}
                <div id="listening-text-content"
                     contenteditable="true"
                     @mouseup="handleTextSelection()"
                     @input="updateContentFromEditable()"
                     class="w-full p-6 outline-none font-serif text-2xl min-h-[350px] max-h-[500px] overflow-y-auto bg-[#fbf9f3] text-slate-900"
                     style="line-height: 2.0; letter-spacing: 0.08em;">
                </div>

                {{-- Status bar --}}
                <div class="bg-slate-50 border-t border-slate-200 px-6 py-3">
                    <p class="text-[11px] text-slate-500 font-medium">
                        💡 Bôi đen một Hán tự/cụm từ để thêm Pinyin/nghĩa. Click vào chữ Hán màu vàng để chỉnh sửa.
                    </p>
                </div>
            </div>
        </div>

        {{-- ==================== CHẾ ĐỘ: THƯ VIỆN BÀI HỌC ==================== --}}
        <div x-show="listeningStep === 'library'" class="flex flex-col gap-3 animate-fade-in-up">
            
            {{-- BOX 1: HEADER THƯ VIỆN --}}
            <div class="bg-[#1e293b] border border-slate-700/50 rounded-xl p-5 md:p-6 shadow-lg">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <button @click="listeningStep = 'editor'" 
                            class="flex items-center gap-2 text-red-300 hover:text-red-200 font-bold text-base transition-colors">
                        ← Quay lại Soạn thảo
                    </button>
                    <div class="flex items-center gap-3">
                        <input type="text" 
                               x-model="newTopicName" 
                               placeholder="Nhập tên chủ đề mới..." 
                               class="px-4 py-2 text-sm bg-[#0f172a] text-white border border-slate-600 rounded-xl outline-none focus:ring-2 focus:ring-rose-500 w-48 sm:w-60">
                        <button @click="createNewTopic()" 
                                class="px-5 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-sm font-bold transition-all shadow-lg hover:shadow-xl">
                            Tạo chủ đề
                        </button>
                    </div>
                </div>
            </div>

            {{-- Layout Sidebar & Main Content (2 boxes) --}}
            <div class="flex flex-col md:flex-row gap-3 min-h-[65vh]">
                
                {{-- BOX 2: SIDEBAR CHỦ ĐỀ --}}
                <div class="w-full md:w-72 bg-[#1e293b] border border-slate-700/50 rounded-xl p-4 overflow-y-auto flex flex-col gap-2 shrink-0 shadow-lg">
                    <h4 class="text-xs font-black text-slate-400 uppercase tracking-wider mb-2 px-1">📁 Chủ đề bài đọc</h4>
                    
                    <!-- Mục mặc định "Tất cả" -->
                    <button @click="selectedLibraryTopicId = 'all'"
                            class="w-full text-left px-4 py-3 rounded-xl transition-all duration-300 text-sm font-bold flex justify-between items-center border"
                            :class="selectedLibraryTopicId === 'all' 
                                ? 'bg-rose-900/30 text-rose-300 border-rose-500 shadow-lg' 
                                : 'bg-[#0f172a] text-slate-300 border-slate-600 hover:bg-slate-800'">
                        <span>📂 Tất cả bài học</span>
                        <span class="bg-rose-500 text-white px-3 py-1 rounded-full text-xs font-bold shadow-md" 
                              x-text="listeningLessons.length"></span>
                    </button>
                    
                    <!-- Danh sách chủ đề tùy biến -->
                    <template x-for="topic in listeningTopics" :key="topic.id">
                        <div class="group flex items-center justify-between rounded-xl transition-all duration-300 border"
                             :class="selectedLibraryTopicId == topic.id 
                                 ? 'bg-rose-900/30 text-rose-300 border-rose-500 shadow-lg' 
                                 : 'bg-[#0f172a] text-slate-300 border-slate-600 hover:bg-slate-800'">
                            <button @click="selectedLibraryTopicId = topic.id"
                                    class="flex-1 text-left px-4 py-3 text-sm font-bold truncate"
                                    x-text="'📁 ' + topic.name">
                            </button>
                            <div class="flex items-center gap-2 pr-3">
                                <span class="bg-slate-700 text-slate-300 px-2 py-0.5 rounded-full text-[10px] font-bold" 
                                      x-text="listeningLessons.filter(l => l.topic_id == topic.id).length"></span>
                                <button @click="deleteTopic(topic.id)"
                                        class="opacity-0 group-hover:opacity-100 text-red-400 hover:text-red-300 font-bold p-1 transition-all text-sm"
                                        title="Xóa chủ đề">
                                    ✕
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
                
                {{-- BOX 3: NỘI DUNG CHÍNH DANH SÁCH BÀI HỌC --}}
                <div class="flex-1 bg-[#1e293b] border border-slate-700/50 rounded-xl p-6 overflow-y-auto shadow-lg">
                    <div x-show="listeningLessonsLoading" class="flex justify-center items-center py-20">
                        <div class="w-10 h-10 border-4 border-rose-500/30 border-t-rose-500 rounded-full animate-spin"></div>
                    </div>
                    
                    <div x-show="!listeningLessonsLoading">
                        <!-- Grid bài học -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <template x-for="lesson in listeningLessons.filter(l => selectedLibraryTopicId === 'all' || l.topic_id == selectedLibraryTopicId)" :key="lesson.id">
                                <div class="bg-[#0f172a] border border-slate-600 hover:border-rose-500 rounded-xl p-5 shadow-lg hover:shadow-xl transition-all duration-300 cursor-pointer flex flex-col justify-between group relative overflow-hidden"
                                     @click="openLessonInNewTab(lesson.id)">
                                    <div class="flex-1">
                                        <div class="flex justify-between items-start gap-3 mb-3">
                                            <h4 class="font-extrabold text-white text-base leading-snug group-hover:text-rose-400 transition-colors" x-text="lesson.title"></h4>
                                            <button @click.stop="deleteListeningLesson(lesson.id)"
                                                    class="text-slate-400 hover:text-red-400 hover:bg-red-900/30 p-2 rounded-xl transition-all"
                                                    title="Xóa bài đọc">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                        <p class="text-slate-400 text-sm line-clamp-3 mb-4 leading-relaxed" x-text="lesson.content_preview"></p>
                                    </div>
                                    <div class="flex flex-wrap gap-2 justify-between items-center text-xs text-slate-400 border-t border-slate-700 pt-3">
                                        <span>📅 <span x-text="lesson.created_at"></span></span>
                                        <div class="flex items-center gap-2">
                                            <span class="bg-rose-900/30 text-rose-300 px-3 py-1 rounded-xl font-semibold text-xs border border-rose-500/50" x-text="lesson.topic?.name || 'Chưa phân loại'"></span>
                                            <span class="font-semibold bg-slate-800 text-slate-300 px-3 py-1 rounded-full text-xs border border-slate-600">📖 <span x-text="lesson.word_count"></span> từ</span>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                        
                        <!-- Trạng thái rỗng -->
                        <div x-show="listeningLessons.filter(l => selectedLibraryTopicId === 'all' || l.topic_id == selectedLibraryTopicId).length === 0" 
                             class="text-center py-20 bg-[#0f172a] rounded-xl border border-dashed border-slate-600">
                            <div class="text-5xl mb-3">📭</div>
                            <p class="text-slate-400 text-base font-semibold">Chưa có bài học nào trong chủ đề này.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

{{-- Dialog nhập nghĩa --}}
<div x-show="showWordDialog && currentStep === 'listening'"
     x-cloak
     class="fixed inset-0 z-[1001] flex items-center justify-center p-4"
     style="background-color: rgba(0,0,0,0.5);"
     @click.away="showWordDialog = false">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6">
        <h3 class="text-xl font-bold text-slate-800 mb-3">📝 Ghi nghĩa chữ Hán</h3>
        <div class="bg-slate-100 p-3 rounded-lg mb-4">
            <span class="font-serif text-2xl font-bold text-red-600" x-text="currentWord"></span>
        </div>
        <textarea x-model="wordMeaning"
                  rows="3"
                  placeholder="Nhập phiên âm Pinyin, loại từ hoặc nghĩa tiếng Việt..."
                  class="w-full p-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-red-500 mb-4">
        </textarea>
        <div class="flex justify-end gap-3">
            <button @click="showWordDialog = false" class="px-4 py-2 bg-slate-200 rounded-lg text-sm">Hủy</button>
            <button @click="saveWordMeaning()" class="px-4 py-2 bg-red-500 text-white rounded-lg text-sm">Lưu</button>
        </div>
    </div>
</div>

{{-- Dialog chỉnh sửa nghĩa --}}
<div x-show="showEditDialog && currentStep === 'listening'"
     x-cloak
     class="fixed inset-0 z-[1001] flex items-center justify-center p-4"
     style="background-color: rgba(0,0,0,0.5);"
     @click.away="showEditDialog = false">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6">
        <h3 class="text-xl font-bold text-slate-800 mb-3">✏️ Sửa nghĩa chữ Hán</h3>
        <div class="bg-slate-100 p-3 rounded-lg mb-4">
            <span class="font-serif text-2xl font-bold text-red-600" x-text="editWordText"></span>
        </div>
        <textarea x-model="editWordMeaning"
                  rows="3"
                  class="w-full p-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-red-500 mb-4">
        </textarea>
        <div class="flex justify-end gap-3">
            <button @click="showEditDialog = false" class="px-4 py-2 bg-slate-200 rounded-lg text-sm">Hủy</button>
            <button @click="saveEditMeaning()" class="px-4 py-2 bg-red-500 text-white rounded-lg text-sm">Lưu</button>
        </div>
    </div>
</div>

<style>
    .listening-marked-word {
        background-color: #fef3c7;
        border-radius: 4px;
        padding: 0 2px;
        cursor: pointer;
        transition: all 0.2s;
    }
    .listening-marked-word:hover {
        background-color: #fde68a;
        transform: scale(1.02);
    }
    .meaning-indicator {
        display: inline-block;
        margin-left: 2px;
        font-size: 10px;
        opacity: 0.6;
    }
    
    .listening-tooltip {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        padding: 12px 16px;
        min-width: 200px;
        z-index: 1002;
        border: 1px solid #e5e7eb;
    }
    .tooltip-word {
        color: #dc2626;
        font-family: ui-serif, Georgia, Cambria, "Times New Roman", Times, serif;
        font-size: 22px;
        font-weight: bold;
        margin-bottom: 4px;
    }
    .tooltip-meaning {
        color: #374151;
        font-size: 14px;
        margin-bottom: 8px;
        padding-bottom: 8px;
        border-bottom: 1px solid #e5e7eb;
    }
    .tooltip-actions {
        display: flex;
        gap: 8px;
        justify-content: flex-end;
    }
    .tooltip-actions button {
        padding: 4px 12px;
        border-radius: 6px;
        font-size: 12px;
        cursor: pointer;
        border: none;
        transition: all 0.2s;
    }
    .tooltip-edit {
        background-color: #3b82f6;
        color: white;
    }
    .tooltip-edit:hover {
        background-color: #2563eb;
    }
    .tooltip-delete {
        background-color: #ef4444;
        color: white;
    }
    .tooltip-delete:hover {
        background-color: #dc2626;
    }
    
    [contenteditable="true"]:focus {
        outline: none;
    }
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
