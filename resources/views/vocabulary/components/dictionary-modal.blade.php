{{-- MODAL TRA TỪ ĐIỂN CHUYÊN SÂU --}}
<div x-show="showDictionaryModal"
     x-cloak
     class="fixed inset-0 z-[1000] flex items-center justify-center p-4"
     style="background-color: rgba(0,0,0,0.7); backdrop-filter: blur(4px);"
     @click.away="closeDictionaryModal()">
    
    <div class="bg-white rounded-3xl shadow-[0_20px_50px_rgba(0,0,0,0.6)] w-full max-w-4xl h-[85vh] flex flex-col overflow-hidden">
        
        {{-- Header --}}
        <div class="flex justify-between items-center px-6 py-4 border-b bg-gradient-to-r from-purple-500 to-pink-500">
            <div class="flex items-center gap-3">
                <span class="text-3xl">📖</span>
                <h3 class="text-white font-bold text-xl">TỪ ĐIỂN TIẾNG ANH</h3>
            </div>
            <button @click="closeDictionaryModal()"
                    class="text-white hover:text-gray-200 text-4xl leading-none transition transform hover:scale-110">
                &times;
            </button>
        </div>
        
        {{-- Nội dung --}}
        <div class="flex-1 overflow-y-auto p-6">
            
            {{-- Loading --}}
            <div x-show="dictionaryLoading" class="text-center py-12">
                <div class="text-5xl mb-4 animate-spin">⏳</div>
                <p class="text-gray-500">Đang tra cứu từ điển...</p>
            </div>
            
            {{-- Error --}}
            <div x-show="dictionaryError" class="text-center py-12">
                <div class="text-5xl mb-4">😵</div>
                <p class="text-red-500" x-text="dictionaryError"></p>
                <button @click="closeDictionaryModal()" 
                        class="mt-4 px-4 py-2 bg-gray-500 text-white rounded-lg">
                    Đóng
                </button>
            </div>
            
            {{-- Kết quả - CHỈ HIỂN THỊ KHI CÓ DỮ LIỆU VÀ KHÔNG LOADING --}}
            <template x-if="!dictionaryLoading && !dictionaryError && dictionaryData">
                <div class="space-y-6">
                    
                    {{-- TIÊU ĐỀ TỪ --}}
                    <div class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-2xl p-6 text-center">
                        <h2 class="text-5xl font-bold text-purple-700" 
                            x-text="dictionaryData?.word || 'Đang tải...'">
                        </h2>
                        <div class="text-xl text-gray-500 font-mono mt-2" 
                             x-text="dictionaryData?.phonetic || 'Chưa có phiên âm'">
                        </div>
                        <button @click="speakWord(dictionaryData?.word)"
                                class="mt-3 px-5 py-2 bg-blue-500 text-white rounded-full text-sm hover:bg-blue-600 transition">
                            🔊 Nghe phát âm
                        </button>
                    </div>
                    
                    {{-- ĐỊNH NGHĨA THEO TỪNG TỪ LOẠI --}}
                    <div class="bg-white border rounded-2xl p-5 shadow-sm">
                        <h3 class="text-xl font-bold text-purple-600 mb-4 flex items-center gap-2">
                            📚 ĐỊNH NGHĨA CHI TIẾT
                        </h3>
                        
                        <div x-show="!dictionaryData?.meanings || dictionaryData?.meanings?.length === 0" 
                             class="text-center py-8 text-gray-500">
                            Không có định nghĩa cho từ này
                        </div>
                        
                        <template x-for="(meaning, idx) in (dictionaryData?.meanings || [])" :key="idx">
                            <div class="mb-5 border-b pb-4 last:border-0">
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="text-sm font-semibold px-3 py-1 rounded-full"
                                          :class="{
                                              'bg-blue-100 text-blue-700': meaning?.partOfSpeech === 'noun',
                                              'bg-indigo-100 text-indigo-700': meaning?.partOfSpeech === 'pronoun',
                                              'bg-green-100 text-green-700': meaning?.partOfSpeech === 'verb',
                                              'bg-lime-100 text-lime-700': meaning?.partOfSpeech === 'auxiliary verb' || meaning?.partOfSpeech === 'modal verb',
                                              'bg-purple-100 text-purple-700': meaning?.partOfSpeech === 'adj' || meaning?.partOfSpeech === 'adjective',
                                              'bg-orange-100 text-orange-700': meaning?.partOfSpeech === 'adv' || meaning?.partOfSpeech === 'adverb',
                                              'bg-teal-100 text-teal-700': meaning?.partOfSpeech === 'preposition',
                                              'bg-yellow-100 text-yellow-700': meaning?.partOfSpeech === 'conjunction',
                                              'bg-cyan-100 text-cyan-700': meaning?.partOfSpeech === 'determiner',
                                              'bg-sky-100 text-sky-700': meaning?.partOfSpeech === 'article',
                                              'bg-rose-100 text-rose-700': meaning?.partOfSpeech === 'interjection'
                                          }"
                                          x-text="meaning?.partOfSpeech ? meaning.partOfSpeech.toUpperCase() : 'TỪ'">
                                    </span>
                                </div>
                                
                                <template x-for="(def, defIdx) in (meaning?.definitions || [])" :key="defIdx">
                                    <div class="ml-4 mt-3">
                                        <div class="flex gap-2">
                                            <span class="text-purple-500 font-bold" x-text="defIdx + 1 + '.'"></span>
                                            <p class="text-gray-700 flex-1" x-text="def?.definition"></p>
                                        </div>
                                        <p x-show="def?.example" 
                                           class="text-gray-500 italic text-sm mt-1 ml-6">
                                            💡 "<span x-text="def?.example"></span>"
                                        </p>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>
                    
                    {{-- Nguồn tham khảo --}}
                    <div class="text-xs text-gray-400 text-center pt-4 border-t">
                        📌 Dữ liệu từ Free Dictionary API
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
