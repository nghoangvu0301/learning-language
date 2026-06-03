<!-- ADD VOCAB MODAL -->
<div x-show="showAddModal" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
    <div class="fixed inset-0 bg-black/40 backdrop-blur-sm transition-opacity" @click="showAddModal = false"></div>
    
    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="relative bg-white rounded-3xl shadow-[0_20px_50px_rgba(0,0,0,0.6)] w-full max-w-4xl p-6 md:p-8 overflow-hidden transform transition-all">
            
            <!-- Header -->
            <div class="flex items-center justify-between mb-8 border-b border-red-50 pb-4">
                <h3 class="text-2xl font-black text-gray-800 flex items-center gap-3">
                    <span class="text-3xl">➕</span> Thêm từ vựng Hán ngữ mới
                </h3>
                <button @click="showAddModal = false" class="text-gray-400 hover:text-red-500 hover:bg-red-50 p-2 rounded-xl transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Content -->
            <div class="max-h-[60vh] overflow-y-auto pr-2 custom-scrollbar space-y-4">
                <template x-for="(row, index) in rows" :key="index">
                    <div class="flex flex-col md:flex-row gap-4 p-4 bg-gray-50 rounded-2xl border border-gray-100 items-start md:items-center group">
                        
                        <!-- Word & Pinyin -->
                        <div class="w-full md:w-1/3 space-y-2">
                            <input type="text" x-model="row.word" placeholder="Hán tự (VD: 你好)" 
                                   class="w-full font-serif text-xl px-4 py-3 border-gray-200 rounded-xl focus:ring-red-500 focus:border-red-500 shadow-sm transition">
                            <input type="text" x-model="row.pinyin" placeholder="Pinyin (VD: nǐ hǎo)" 
                                   class="w-full px-4 py-2 border-gray-200 rounded-xl focus:ring-red-500 focus:border-red-500 shadow-sm transition text-sm">
                        </div>

                        <!-- Meaning & Type -->
                        <div class="w-full md:w-1/3 space-y-2">
                            <input type="text" x-model="row.meaning" placeholder="Nghĩa tiếng Việt" 
                                   class="w-full px-4 py-3 border-gray-200 rounded-xl focus:ring-red-500 focus:border-red-500 shadow-sm transition">
                            <select x-model="row.type" 
                                    class="w-full px-4 py-2 border-gray-200 rounded-xl focus:ring-red-500 focus:border-red-500 shadow-sm transition text-gray-600 text-sm">
                                <option value="noun">Danh từ</option>
                                <option value="pron">Đại từ</option>
                                <option value="verb">Động từ</option>
                                <option value="aux">Trợ động từ</option>
                                <option value="adj">Tính từ</option>
                                <option value="adv">Trạng từ</option>
                                <option value="numeral">Số từ</option>
                                <option value="measure">Lượng từ</option>
                                <option value="prep">Giới từ</option>
                                <option value="conj">Liên từ</option>
                                <option value="particle">Trợ từ</option>
                                <option value="interj">Thán từ</option>
                                <option value="onomat">Tượng thanh</option>
                                <option value="idiom">Thành ngữ</option>
                                <option value="phrase">Cụm từ</option>
                            </select>
                        </div>
                        
                        <!-- Tone & Radical -->
                        <div class="w-full md:w-1/4 space-y-2">
                            <select x-model="row.tone" 
                                    class="w-full px-4 py-2 border-gray-200 rounded-xl focus:ring-red-500 focus:border-red-500 shadow-sm transition text-gray-600 text-sm">
                                <option value="">- Chọn Thanh điệu -</option>
                                <option value="1">Thanh 1</option>
                                <option value="2">Thanh 2</option>
                                <option value="3">Thanh 3</option>
                                <option value="4">Thanh 4</option>
                                <option value="0">Thanh nhẹ</option>
                            </select>
                            <input type="number" x-model="row.radical_id" placeholder="ID Bộ thủ (nếu có)" 
                                   class="w-full px-4 py-2 border-gray-200 rounded-xl focus:ring-red-500 focus:border-red-500 shadow-sm transition text-sm">
                        </div>

                        <!-- Remove button -->
                        <button @click="removeRow(index)" class="self-end md:self-center p-3 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition md:opacity-0 md:group-hover:opacity-100 focus:opacity-100">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </template>
                
                <button @click="addRow()" class="w-full py-4 border-2 border-dashed border-red-200 text-red-500 hover:bg-red-50 hover:border-red-400 rounded-2xl font-bold transition flex justify-center items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Thêm một hàng
                </button>
            </div>

            <!-- Footer -->
            <div class="mt-8 pt-6 border-t border-gray-100 flex flex-wrap justify-end gap-3 bg-white relative z-20">
                <button @click="showAddModal = false" class="px-6 py-3 bg-gray-100 text-gray-700 font-bold rounded-xl hover:bg-gray-200 transition">Hủy bỏ</button>
                <button @click="saveAll()" :disabled="vocabSaving"
                        class="px-8 py-3 bg-red-500 text-white font-bold rounded-xl hover:bg-red-600 shadow-[0_8px_20px_rgba(0,0,0,0.5)] shadow-red-200 transition disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2 min-w-[140px]">
                    <span x-show="!vocabSaving">Lưu từ vựng</span>
                    <span x-show="vocabSaving" class="flex items-center gap-2">
                        <div class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
                        Đang lưu...
                    </span>
                </button>
            </div>
            
        </div>
    </div>
</div>
