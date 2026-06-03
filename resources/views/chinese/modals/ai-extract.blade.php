{{-- ══════════════════════════════════════════
     MODAL: AI Trích Xuất Từ Vựng Tiếng Trung
     Tab "Từ ảnh" và "Từ văn bản"
     Layout: 2 cột — Input trái | Kết quả phải
══════════════════════════════════════════ --}}
<div x-show="showAiModal"
     class="fixed inset-0 bg-slate-900/70 flex items-center justify-center p-4 z-[999] backdrop-blur-md"
     x-transition
     x-cloak>

    <div class="bg-white rounded-[50px] shadow-[0_20px_50px_rgba(0,0,0,0.6)] w-full max-w-7xl max-h-[95vh] flex flex-col border-8 border-red-50">

        {{-- Header --}}
        <div class="p-8 border-b-4 border-red-100 flex justify-between items-center bg-gradient-to-r from-red-50 to-orange-50 rounded-t-[42px]">
            <div>
                <h3 class="text-4xl font-black text-red-600 uppercase">🤖 AI Trích Xuất Hán Ngữ</h3>
                <p class="text-red-400 mt-1 text-lg">Dán ảnh hoặc văn bản — AI sẽ tự phân tích và trích xuất chữ Hán, Pinyin & nghĩa</p>
            </div>
            <button @click="closeAiModal()" class="text-red-300 hover:text-red-600 text-6xl leading-none">&times;</button>
        </div>

        {{-- Body: 2 cột --}}
        <div class="flex flex-1 overflow-hidden">

            {{-- ── Cột trái: Input ── --}}
            <div class="w-1/2 p-8 border-r-4 border-red-50 flex flex-col gap-6 overflow-y-auto">

                {{-- Tab switcher --}}
                <div class="flex gap-3 bg-red-50 p-2 rounded-2xl">
                    <button @click="aiTab = 'image'"
                            :class="aiTab === 'image' ? 'bg-white shadow-[0_4px_12px_rgba(0,0,0,0.45)] text-red-600 font-black' : 'text-red-400 hover:text-red-600'"
                            class="flex-1 py-3 rounded-xl text-xl transition-all duration-200 font-semibold">
                        🖼️ Từ Ảnh
                    </button>
                    <button @click="aiTab = 'text'"
                            :class="aiTab === 'text' ? 'bg-white shadow-[0_4px_12px_rgba(0,0,0,0.45)] text-red-600 font-black' : 'text-red-400 hover:text-red-600'"
                            class="flex-1 py-3 rounded-xl text-xl transition-all duration-200 font-semibold">
                        📄 Từ Văn Bản
                    </button>
                </div>

                {{-- Tab: Từ Ảnh --}}
                <div x-show="aiTab === 'image'" class="flex flex-col gap-4">

                    {{-- Drop zone --}}
                    <div class="relative border-4 border-dashed border-red-200 rounded-3xl p-8 text-center cursor-pointer hover:border-red-400 hover:bg-red-50/50 transition-all"
                         @dragover.prevent
                         @drop.prevent="handleImageDrop($event)"
                         @click="$refs.fileInput.click()">

                        {{-- Placeholder --}}
                        <div x-show="!aiImagePreview" class="flex flex-col items-center gap-3">
                            <span class="text-6xl">📸</span>
                            <p class="text-xl font-bold text-red-500">Kéo thả ảnh tiếng Trung vào đây</p>
                            <p class="text-gray-400">hoặc click để chọn file</p>
                            <p class="text-sm text-gray-400 mt-2">Hỗ trợ: JPG, PNG, WEBP</p>
                            <div class="mt-2 px-6 py-2 bg-red-100 rounded-full text-red-600 font-semibold text-sm">
                                Cũng có thể dán (Ctrl+V) ảnh từ clipboard 📋
                            </div>
                        </div>

                        {{-- Preview --}}
                        <div x-show="aiImagePreview" class="relative">
                            <img :src="aiImagePreview" class="max-h-64 mx-auto rounded-2xl shadow-[0_8px_20px_rgba(0,0,0,0.5)] object-contain">
                            <button @click.stop="clearImage()"
                                    class="absolute top-2 right-2 bg-red-500 text-white rounded-full w-9 h-9 flex items-center justify-center text-lg shadow hover:bg-red-600 transition">
                                ✕
                            </button>
                        </div>
                    </div>

                    <input type="file" x-ref="fileInput" accept="image/*" class="hidden" @change="handleFileSelect($event)">

                    {{-- Hướng dẫn thêm --}}
                    <div>
                        <label class="block text-lg font-bold text-red-600 mb-2">💬 Hướng dẫn thêm (tuỳ chọn)</label>
                        <input type="text"
                               x-model="aiExtraInstruction"
                               placeholder="Ví dụ: Chỉ lấy từ HSK 1, bỏ qua các từ quá dễ..."
                               class="w-full p-4 text-lg rounded-xl border-2 border-red-200 focus:border-red-400 outline-none">
                    </div>

                    <button @click="extractFromImage()"
                            :disabled="!aiImagePreview || aiLoading"
                            class="w-full py-5 bg-gradient-to-r from-red-500 to-orange-500 text-white rounded-2xl text-2xl font-black shadow-[0_15px_30px_rgba(0,0,0,0.55)] hover:from-red-600 hover:to-orange-600 transition disabled:opacity-50 disabled:cursor-not-allowed transform active:scale-95 flex items-center justify-center gap-2">
                        <span x-show="!aiLoading">✨ Phân Tích Ảnh Bằng AI</span>
                        <span x-show="aiLoading" class="flex items-center gap-2">
                            <div class="w-6 h-6 border-4 border-white/30 border-t-white rounded-full animate-spin"></div>
                            Đang phân tích ảnh...
                        </span>
                    </button>
                </div>

                {{-- Tab: Từ Văn Bản --}}
                <div x-show="aiTab === 'text'" class="flex flex-col gap-4">
                    <div>
                        <label class="block text-lg font-bold text-red-600 mb-2">📝 Dán văn bản tiếng Trung vào đây</label>
                        <textarea x-model="aiTextInput"
                                  rows="10"
                                  placeholder="Paste đoạn văn, bài báo hoặc hội thoại chữ Hán vào đây, AI sẽ tự động phân tách và phiên âm Pinyin..."
                                  class="w-full p-4 text-lg rounded-xl border-2 border-red-200 focus:border-red-400 outline-none resize-none">
                        </textarea>
                    </div>
                    <button @click="extractFromText()"
                            :disabled="!aiTextInput.trim() || aiLoading"
                            class="w-full py-5 bg-gradient-to-r from-red-500 to-orange-500 text-white rounded-2xl text-2xl font-black shadow-[0_15px_30px_rgba(0,0,0,0.55)] hover:from-red-600 hover:to-orange-600 transition disabled:opacity-50 disabled:cursor-not-allowed transform active:scale-95 flex items-center justify-center gap-2">
                        <span x-show="!aiLoading">✨ Phân Tích Văn Bản Bằng AI</span>
                        <span x-show="aiLoading" class="flex items-center gap-2">
                            <div class="w-6 h-6 border-4 border-white/30 border-t-white rounded-full animate-spin"></div>
                            Đang phân tích văn bản...
                        </span>
                    </button>
                </div>
            </div>

            {{-- ── Cột phải: Kết quả ── --}}
            <div class="w-1/2 p-8 flex flex-col overflow-y-auto">

                {{-- Placeholder --}}
                <div x-show="!aiLoading && aiResults.length === 0 && !aiError"
                     class="flex flex-col items-center justify-center h-full text-center gap-4 text-gray-300">
                    <span class="text-8xl">🔍</span>
                    <p class="text-2xl font-bold">Kết quả sẽ hiển thị ở đây</p>
                    <p class="text-lg">Nhập ảnh hoặc văn bản rồi bấm phân tích</p>
                </div>

                {{-- Loading AI --}}
                <div x-show="aiLoading"
                     class="flex flex-col items-center justify-center h-full text-center gap-4">
                    <div class="text-8xl animate-bounce">🤖</div>
                    <p class="text-2xl font-bold text-red-600">AI đang trích xuất tiếng Trung...</p>
                    <p class="text-gray-400">Thường mất 3–10 giây</p>
                </div>

                {{-- Error --}}
                <div x-show="!aiLoading && aiError"
                     class="flex flex-col items-center justify-center h-full text-center gap-4">
                    <span class="text-7xl">😵</span>
                    <p class="text-2xl font-bold text-red-500">Có lỗi xảy ra</p>
                    <p class="text-lg text-red-400 bg-red-50 p-4 rounded-2xl" x-text="aiError"></p>
                </div>

                {{-- Kết quả --}}
                <div x-show="!aiLoading && aiResults.length > 0" class="flex flex-col gap-4 h-full">

                    {{-- Tiêu đề + chọn tất cả --}}
                    <div class="flex justify-between items-center">
                        <h4 class="text-2xl font-black text-red-700">
                            🎯 Tìm thấy <span x-text="aiResults.length" class="text-orange-500"></span> từ vựng
                        </h4>
                        <div class="flex gap-2">
                            <button @click="selectAllAiResults()"
                                    class="text-sm px-4 py-2 bg-red-100 text-red-600 rounded-xl font-bold hover:bg-red-200 transition">
                                Chọn tất cả
                            </button>
                            <button @click="deselectAllAiResults()"
                                    class="text-sm px-4 py-2 bg-gray-100 text-gray-500 rounded-xl font-bold hover:bg-gray-200 transition">
                                Bỏ chọn
                            </button>
                        </div>
                    </div>

                    {{-- Danh sách từ --}}
                    <div class="flex-1 overflow-y-auto space-y-3 pr-1">
                        <template x-for="(item, idx) in aiResults" :key="idx">
                            <div class="flex items-start gap-3 p-4 rounded-2xl border-2 transition cursor-pointer"
                                 :class="item.selected ? 'border-red-400 bg-red-50' : 'border-gray-100 bg-white hover:border-red-200'"
                                 @click="item.selected = !item.selected">

                                {{-- Checkbox --}}
                                <div class="mt-1 w-6 h-6 rounded-lg border-2 flex items-center justify-center flex-shrink-0 transition"
                                     :class="item.selected ? 'bg-red-500 border-red-500' : 'border-gray-300'">
                                    <span x-show="item.selected" class="text-white text-xs font-black">✓</span>
                                </div>

                                {{-- Nội dung từ --}}
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="font-serif font-black text-2xl text-red-700" x-text="item.word"></span>
                                        <span class="text-sm font-mono text-gray-500 bg-gray-100 px-2 py-0.5 rounded" x-text="item.pinyin || ''"></span>
                                        <span class="text-xs px-2 py-0.5 rounded-full font-semibold bg-red-100 text-red-700"
                                              x-text="item.type === 'noun' ? '📖 Danh từ'
                                                    : item.type === 'pron' ? ' Đại từ'
                                                    : item.type === 'verb' ? '⚡ Động từ' 
                                                    : item.type === 'aux' ? ' Trợ động từ'
                                                    : item.type === 'adj'  ? '🎨 Tính từ'
                                                    : item.type === 'adv'  ? '🌀 Trạng từ'
                                                    : item.type === 'numeral' ? ' Số từ'
                                                    : item.type === 'measure' ? ' Lượng từ'
                                                    : item.type === 'prep' ? ' Giới từ'
                                                    : item.type === 'conj' ? ' Liên từ'
                                                    : item.type === 'particle' ? ' Trợ từ'
                                                    : item.type === 'interj' ? ' Thán từ'
                                                    : item.type === 'onomat' ? ' Tượng thanh'
                                                    : item.type === 'idiom' ? ' Thành ngữ'
                                                    : item.type === 'phrase' ? '🌀 Cụm từ'
                                                    : '📌 ' + item.type">
                                        </span>
                                    </div>
                                    <p class="text-gray-600 mt-1" x-text="item.meaning"></p>
                                </div>
                            </div>
                        </template>
                    </div>

                    {{-- Nút lưu --}}
                    <div class="pt-4 border-t-2 border-red-50">
                        <button @click="saveAiResults()"
                                :disabled="aiResults.filter(r => r.selected).length === 0 || aiSaving"
                                class="w-full py-5 bg-gradient-to-r from-red-500 to-orange-500 text-white rounded-2xl text-2xl font-black shadow-[0_15px_30px_rgba(0,0,0,0.55)] hover:from-red-600 hover:to-orange-600 transition disabled:opacity-50 disabled:cursor-not-allowed transform active:scale-95 flex items-center justify-center gap-2">
                            <span x-show="!aiSaving">
                                💾 Lưu <span x-text="aiResults.filter(r => r.selected).length"></span> Từ Đã Chọn
                            </span>
                            <span x-show="aiSaving" class="flex items-center gap-2">
                                <div class="w-6 h-6 border-4 border-white/30 border-t-white rounded-full animate-spin"></div>
                                Đang lưu kết quả...
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
