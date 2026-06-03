{{-- ══════════════════════════════════════════
     MODAL: Thêm từ thủ công
     Bảng nhập nhiều từ cùng lúc
══════════════════════════════════════════ --}}
<div x-show="showAddModal"
     class="fixed inset-0 bg-slate-900/60 flex items-center justify-center p-4 z-[999] backdrop-blur-md"
     x-transition
     x-cloak>

    <div class="bg-white rounded-[50px] shadow-full w-full max-w-6xl max-h-[90vh] flex flex-col border-8 border-pink-50">

        {{-- Header --}}
        <div class="p-8 border-b-4 border-pink-50 flex justify-between items-center bg-pink-50 rounded-t-[42px]">
            <h3 class="text-4xl font-black text-pink-600 uppercase">📝 Thêm từ vựng mới</h3>
            <button @click="showAddModal = false"
                    class="text-pink-300 hover:text-pink-600 text-6xl leading-none">
                &times;
            </button>
        </div>

        {{-- Body: bảng nhập liệu --}}
        <div class="p-8 overflow-y-auto flex-1">
            <table class="w-full border-separate border-spacing-y-4">
                <thead>
                    <tr class="text-left text-pink-300 text-xl uppercase italic">
                        <th class="px-4">Từ gốc (English)</th>
                        <th class="px-4">Loại từ</th>
                        <th class="px-4">Nghĩa (Việt)</th>
                        <th class="w-16"></th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="(row, index) in rows" :key="index">
                        <tr class="bg-pink-50/30 rounded-2xl">
                            <td class="p-4">
                                <input type="text"
                                       x-model="row.word"
                                       placeholder="Ví dụ: Beautiful"
                                       class="w-full p-4 text-xl rounded-xl border-2 border-pink-200 focus:border-pink-400 outline-none shadow-sm">
                            </td>
                            <td class="p-4 w-64">
                                <select x-model="row.type"
                                        class="w-full p-4 text-xl rounded-xl border-2 border-pink-200 focus:border-pink-400 bg-white shadow-sm">
                                    <option value="noun">📖 Danh từ</option>
                                    <option value="pron">👤 Đại từ</option>
                                    <option value="verb">⚡ Động từ</option>
                                    <option value="aux">🔧 Trợ động từ</option>
                                    <option value="adj">🎨 Tính từ</option>
                                    <option value="adv">🌀 Trạng từ</option>
                                    <option value="prep">📍 Giới từ</option>
                                    <option value="conj">🔗 Liên từ</option>
                                    <option value="det">☝️ Từ hạn định</option>
                                    <option value="article">🔤 Mạo từ</option>
                                    <option value="interj">❗ Thán từ</option>
                                    <option value="phrasal_verb">🧩 Cụm động từ</option>
                                    <option value="idiom">💬 Thành ngữ</option>
                                    <option value="phrase">📝 Cụm từ</option>
                                </select>
                            </td>
                            <td class="p-4">
                                <input type="text"
                                       x-model="row.meaning"
                                       placeholder="Ví dụ: đẹp, xinh đẹp"
                                       class="w-full p-4 text-xl rounded-xl border-2 border-pink-200 focus:border-pink-400 outline-none shadow-sm">
                            </td>
                            <td class="p-4 text-center">
                                <button @click="removeRow(index)"
                                        class="text-3xl hover:scale-125 transition text-red-400">
                                    🗑️
                                </button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>

            <button @click="addRow()"
                    class="mt-6 text-pink-600 font-black text-2xl hover:text-pink-800 transition">
                + THÊM DÒNG MỚI
            </button>
            <p class="text-sm text-gray-400 mt-3 italic">* Dòng bỏ trống sẽ tự động bỏ qua khi lưu.</p>
        </div>

        {{-- Footer --}}
        <div class="p-8 border-t-4 border-pink-50 flex justify-end space-x-6 bg-pink-50 rounded-b-[42px]">
            <button @click="showAddModal = false"
                    class="px-10 py-4 text-pink-400 font-bold text-2xl hover:text-pink-600">
                HỦY
            </button>
            <button @click="saveAll()" :disabled="vocabSaving"
                    class="px-16 py-5 bg-pink-500 text-white rounded-2xl shadow-[0_15px_30px_rgba(0,0,0,0.55)] text-2xl font-black hover:bg-pink-600 transition transform active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed min-w-[240px] flex items-center justify-center gap-3">
                <span x-show="!vocabSaving" class="flex items-center gap-2">
                    💾 LƯU TẤT CẢ
                    (<span x-text="rows.filter(r => r.word && r.word.trim() && r.meaning && r.meaning.trim()).length"></span>)
                </span>
                <span x-show="vocabSaving" class="flex items-center gap-2">
                    <div class="w-6 h-6 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
                    ĐANG LƯU...
                </span>
            </button>
        </div>
    </div>
</div>
