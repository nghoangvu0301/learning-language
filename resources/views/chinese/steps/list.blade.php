{{-- ══════════════════════════════════════════
     STEP: list (Chinese Vocab List Manager)
══════════════════════════════════════════ --}}
<template x-if="currentStep === 'list'">
    <div class="w-full mt-3 h-full p-4 flex flex-col gap-4 animate-fade-in-up relative" x-cloak>

        <div x-show="vocabLoading" class="absolute inset-0 z-30 flex items-center justify-center">
            <div class="w-10 h-10 border-4 rounded-full animate-spin" style="border-color: #334155; border-top-color: #f87171;"></div>
        </div>

        {{-- ── HEADER (TOOLBAR) ── --}}
        <div x-show="!vocabLoading" class="flex-shrink-0 rounded-2xl p-6" style="background-color: #172030;">
            <div class="flex justify-between items-center flex-wrap gap-4 mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center text-xl" style="background-color: #253045; color: #fca5a5;">📖</div>
                    <h2 class="text-2xl font-bold tracking-tight" style="color: #f1f5f9;">Kho Từ Vựng Hán Ngữ</h2>
                </div>
                <div class="flex items-center gap-3">
                    {{-- Bulk Delete --}}
                    <div x-show="selectedIds.length > 0" x-transition>
                        <button @click="bulkDelete()"
                                class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold transition-colors" style="background-color: rgba(239, 68, 68, 0.2); color: #fca5a5; border: 1px solid rgba(239, 68, 68, 0.3);">
                            🗑️ Xóa <span class="text-xs px-2 py-0.5 rounded-full" style="background-color: #dc2626; color: white;" x-text="selectedIds.length"></span>
                        </button>
                    </div>
                    <button @click="closeList()"
                            class="px-5 py-2 rounded-lg text-sm font-semibold transition-colors" style="background-color: #253045; color: #cbd5e1;">
                        ✕ Đóng
                    </button>
                </div>
            </div>

            {{-- Filter & Sort --}}
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex gap-2 p-1 rounded-xl" style="background-color: #253045;">
                    <button @click="changeVocabFilter('all')"
                            class="px-4 py-1.5 rounded-lg text-sm font-semibold transition-all"
                            :class="vocabFilter === 'all' ? 'text-white' : 'text-slate-400 hover:text-slate-200'"
                            :style="vocabFilter === 'all' ? 'background-color: #334155;' : ''">
                        Tất cả
                    </button>
                    <button @click="changeVocabFilter('my')"
                            class="px-4 py-1.5 rounded-lg text-sm font-semibold transition-all"
                            :class="vocabFilter === 'my' ? 'text-white' : 'text-slate-400 hover:text-slate-200'"
                            :style="vocabFilter === 'my' ? 'background-color: #334155;' : ''">
                        Của tôi
                    </button>
                </div>
                
                <div class="flex items-center gap-3">
                    <div class="flex rounded-xl overflow-hidden" style="background-color: #253045;">
                        <button @click="toggleSortOrder('word')" 
                                class="px-3 py-1.5 text-sm font-medium transition-colors border-r" style="border-color: #334155;"
                                :class="vocabSortBy === 'word' ? 'text-slate-100' : 'text-slate-400'"
                                :style="vocabSortBy === 'word' ? 'background-color: #334155;' : '':hover:background-color: #334155;'">
                            <span x-show="vocabSortBy === 'word' && vocabSortOrder === 'asc'">A→Z</span>
                            <span x-show="vocabSortBy === 'word' && vocabSortOrder === 'desc'">Z→A</span>
                            <span x-show="vocabSortBy !== 'word'">Chữ Hán</span>
                        </button>
                        <button @click="toggleSortOrder('created_at')" 
                                class="px-3 py-1.5 text-sm font-medium transition-colors"
                                :class="vocabSortBy === 'created_at' ? 'text-slate-100' : 'text-slate-400'"
                                :style="vocabSortBy === 'created_at' ? 'background-color: #334155;' : '':hover:background-color: #334155;'">
                            <span x-show="vocabSortBy === 'created_at' && vocabSortOrder === 'asc'">Cũ nhất</span>
                            <span x-show="vocabSortBy === 'created_at' && vocabSortOrder === 'desc'">Mới nhất</span>
                            <span x-show="vocabSortBy !== 'created_at'">Ngày tạo</span>
                        </button>
                    </div>
                    
                    <select x-model="vocabPerPage" @change="changeVocabPerPage(vocabPerPage)" 
                            class="text-sm rounded-lg px-3 py-1.5 focus:outline-none" style="background-color: #253045; color: #cbd5e1; border: 1px solid #334155;">
                        <option value="10">10 dòng</option>
                        <option value="20">20 dòng</option>
                        <option value="50">50 dòng</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- ── PHẦN CHỨA DANH SÁCH TỪ VỰNG ── --}}
        <div x-show="!vocabLoading" class="flex-1 overflow-hidden rounded-2xl flex flex-col relative" style="background-color: #172030;">
            
            <div x-show="!vocabLoading && vocabList.length === 0" class="flex flex-col items-center justify-center h-64 text-center px-4">
                <div class="w-16 h-16 rounded-full flex items-center justify-center text-3xl mb-4" style="background-color: #253045; color: #94a3b8;">📭</div>
                <p class="font-medium text-lg" style="color: #94a3b8;">Chưa có từ vựng tiếng Trung nào.</p>
            </div>

            {{-- Table --}}
            <div x-show="!vocabLoading && vocabList.length > 0" class="flex-1 overflow-y-auto">
                <table class="w-full text-left border-collapse min-w-[900px]">
                    <thead class="text-xs uppercase tracking-wider sticky top-0 z-10" style="background-color: #253045;">
                        <tr>
                            <th class="py-3 px-4 w-12 text-center" style="color: #94a3b8;">
                                <input type="checkbox" class="w-4 h-4 rounded focus:ring-2"
                                       style="accent-color: #f87171;"
                                       :checked="isAllSelected()" @change="toggleSelectAll()">
                            </th>
                            <th class="py-3 px-4 font-semibold w-16 text-center" style="color: #94a3b8;">#</th>
                            <th class="py-3 px-4 font-semibold w-1/5" style="color: #94a3b8;">Hán tự</th>
                            <th class="py-3 px-4 font-semibold w-1/6" style="color: #94a3b8;">Pinyin</th>
                            <th class="py-3 px-4 font-semibold w-1/5" style="color: #94a3b8;">Nghĩa Việt</th>
                            <th class="py-3 px-4 font-semibold w-1/6" style="color: #94a3b8;">Loại</th>
                            <th class="py-3 px-4 text-center font-semibold w-28" style="color: #94a3b8;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(item, idx) in vocabList" :key="item.id">
                            <tr class="transition-colors"
                                :class="selectedIds.includes(item.id) ? 'bg-slate-700/50' : (idx % 2 === 0 ? 'bg-slate-800/30' : 'bg-transparent')"
                                @mouseenter="$event.currentTarget.style.backgroundColor='#253045'"
                                @mouseleave="
                                    if (selectedIds.includes(item.id)) {
                                        $event.currentTarget.style.backgroundColor='rgba(71, 85, 105, 0.5)';
                                    } else {
                                        $event.currentTarget.style.backgroundColor = idx % 2 === 0 ? 'rgba(30, 41, 59, 0.3)' : 'transparent';
                                    }
                                ">
                                
                                {{-- Checkbox --}}
                                <td class="py-3 px-4 text-center">
                                    <input type="checkbox" class="w-4 h-4 rounded focus:ring-2 cursor-pointer"
                                           style="accent-color: #f87171;"
                                           :value="item.id" x-model="selectedIds">
                                </td>

                                {{-- STT --}}
                                <td class="py-3 px-4 text-center text-sm" style="color: #64748b;" 
                                    x-text="vocabPagination ? (vocabPagination.current_page - 1) * vocabPerPage + idx + 1 : idx + 1">
                                </td>

                                {{-- Hán tự --}}
                                <td class="py-3 px-4">
                                    <div x-show="editingId !== item.id" class="flex items-center gap-2">
                                        <span class="text-2xl font-serif font-bold" style="color: #f1f5f9;" x-text="item.word"></span>
                                        <button @click="speakChinese(item.word)" class="transition-colors" style="color: #64748b;" :class="'hover:text-red-400'" title="Nghe phát âm">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/></svg>
                                        </button>
                                    </div>
                                    <input x-show="editingId === item.id" type="text" x-model="editForm.word"
                                           class="w-full px-3 py-1.5 font-serif text-lg rounded-lg outline-none" style="background-color: #253045; color: #f1f5f9; border: 1px solid #334155;">
                                </td>

                                {{-- Pinyin --}}
                                <td class="py-3 px-4">
                                    <div x-show="editingId !== item.id" class="text-sm font-mono" style="color: #cbd5e1;" x-text="item.pinyin || ''"></div>
                                    <input x-show="editingId === item.id" type="text" x-model="editForm.pinyin"
                                           class="w-full px-3 py-1.5 font-mono text-sm rounded-lg outline-none" style="background-color: #253045; color: #f1f5f9; border: 1px solid #334155;">
                                </td>

                                {{-- Nghĩa Việt --}}
                                <td class="py-3 px-4">
                                    <div x-show="editingId !== item.id" class="text-sm font-medium" style="color: #cbd5e1;" x-text="item.meaning"></div>
                                    <input x-show="editingId === item.id" type="text" x-model="editForm.meaning"
                                           class="w-full px-3 py-1.5 text-sm rounded-lg outline-none" style="background-color: #253045; color: #f1f5f9; border: 1px solid #334155;">
                                </td>

                                {{-- Loại --}}
                                <td class="py-3 px-4">
                                    <div x-show="editingId !== item.id">
                                        <span x-show="item.type === 'noun'" class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold" style="background-color: rgba(59, 130, 246, 0.2); color: #93c5fd;">Danh từ</span>
                                        <span x-show="item.type === 'pron'" class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold" style="background-color: rgba(139, 92, 246, 0.2); color: #c4b5fd;">Đại từ</span>
                                        <span x-show="item.type === 'verb'" class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold" style="background-color: rgba(34, 197, 94, 0.2); color: #86efac;">Động từ</span>
                                        <span x-show="item.type === 'aux'" class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold" style="background-color: rgba(132, 204, 22, 0.2); color: #bef264;">Trợ động từ</span>
                                        <span x-show="item.type === 'adj'"  class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold" style="background-color: rgba(168, 85, 247, 0.2); color: #d8b4fe;">Tính từ</span>
                                        <span x-show="item.type === 'adv'"  class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold" style="background-color: rgba(245, 158, 11, 0.2); color: #fcd34d;">Trạng từ</span>
                                        <span x-show="item.type === 'numeral'" class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold" style="background-color: rgba(6, 182, 212, 0.2); color: #67e8f9;">Số từ</span>
                                        <span x-show="item.type === 'measure'" class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold" style="background-color: rgba(236, 72, 153, 0.2); color: #f9a8d4;">Lượng từ</span>
                                        <span x-show="item.type === 'prep'" class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold" style="background-color: rgba(20, 184, 166, 0.2); color: #5eead4;">Giới từ</span>
                                        <span x-show="item.type === 'conj'" class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold" style="background-color: rgba(234, 179, 8, 0.2); color: #fde047;">Liên từ</span>
                                        <span x-show="item.type === 'particle'" class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold" style="background-color: rgba(56, 189, 248, 0.2); color: #7dd3fc;">Trợ từ</span>
                                        <span x-show="item.type === 'interj'" class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold" style="background-color: rgba(244, 63, 94, 0.2); color: #fda4af;">Thán từ</span>
                                        <span x-show="item.type === 'onomat'" class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold" style="background-color: rgba(139, 92, 246, 0.2); color: #c4b5fd;">Tượng thanh</span>
                                        <span x-show="item.type === 'idiom'" class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold" style="background-color: rgba(236, 72, 153, 0.2); color: #f9a8d4;">Thành ngữ</span>
                                        <span x-show="item.type === 'phrase'" class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold" style="background-color: rgba(148, 163, 184, 0.2); color: #cbd5e1;">Cụm từ</span>
                                        <span x-show="item.type && !['noun','pron','verb','aux','adj','adv','numeral','measure','prep','conj','particle','interj','onomat','idiom','phrase'].includes(item.type)"
                                              class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold"
                                              style="background-color: rgba(148, 163, 184, 0.2); color: #cbd5e1;"
                                              x-text="'📌 ' + item.type"></span>
                                    </div>
                                    <select x-show="editingId === item.id" x-model="editForm.type"
                                            class="w-full px-3 py-1.5 text-sm rounded-lg outline-none" style="background-color: #253045; color: #f1f5f9; border: 1px solid #334155;">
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
                                        <option x-show="editForm.type && !['noun','pron','verb','aux','adj','adv','numeral','measure','prep','conj','particle','interj','onomat','idiom','phrase'].includes(editForm.type)"
                                                :value="editForm.type"
                                                x-text="'📌 ' + editForm.type"></option>
                                    </select>
                                </td>

                                {{-- Thao tác --}}
                                <td class="py-3 px-4 text-center">
                                    <div x-show="editingId !== item.id" class="flex gap-2 justify-center">
                                        <button @click="startEdit(item)" class="p-2 rounded-xl transition-all" style="background-color: rgba(59, 130, 246, 0.2); color: #93c5fd; border: 1px solid rgba(59, 130, 246, 0.3);" title="Sửa">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                        </button>
                                        <button @click="deleteItem(item.id)" class="p-2 rounded-xl transition-all" style="background-color: rgba(239, 68, 68, 0.2); color: #fca5a5; border: 1px solid rgba(239, 68, 68, 0.3);" title="Xóa">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                    <div x-show="editingId === item.id" class="flex gap-1 justify-center">
                                        <button @click="updateItem(item.id)" :disabled="vocabUpdating"
                                                class="p-1.5 rounded-md transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center" style="background-color: rgba(34, 197, 94, 0.2); color: #86efac;" title="Lưu">
                                            <span x-show="!vocabUpdating">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            </span>
                                            <span x-show="vocabUpdating">
                                                <div class="w-3.5 h-3.5 border-2 rounded-full animate-spin" style="border-color: rgba(34, 197, 94, 0.3); border-top-color: #86efac;"></div>
                                            </span>
                                        </button>
                                        <button @click="cancelEdit()" :disabled="vocabUpdating"
                                                class="p-1.5 rounded-md transition-colors disabled:opacity-50 disabled:cursor-not-allowed" style="background-color: #253045; color: #94a3b8;" title="Hủy">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ── PAGINATION ── --}}
        <div x-show="!vocabLoading && vocabPagination && vocabPagination.last_page > 1" 
             class="flex-shrink-0 rounded-2xl p-4 px-6 flex justify-between items-center text-sm" style="background-color: #172030;">
            
            <div class="hidden md:block" style="color: #94a3b8;">
                Hiển thị <span class="font-medium" style="color: #cbd5e1;" x-text="vocabPagination?.from ?? 0"></span> - 
                <span class="font-medium" style="color: #cbd5e1;" x-text="vocabPagination?.to ?? 0"></span> 
                trong <span class="font-medium" style="color: #cbd5e1;" x-text="vocabPagination?.total ?? 0"></span> kết quả
            </div>

            <div class="flex items-center gap-2">
                <button @click="prevPage()" 
                        :disabled="!vocabPagination || vocabPagination.current_page <= 1"
                        class="px-3 py-1.5 rounded-md transition-colors disabled:opacity-50 disabled:cursor-not-allowed" style="background-color: #253045; color: #cbd5e1; border: 1px solid #334155;">
                    Trước
                </button>
                
                <span class="px-3 py-1.5" style="color: #94a3b8;">
                    Trang <strong style="color: #cbd5e1;" x-text="vocabPagination?.current_page ?? 1"></strong> / <span x-text="vocabPagination?.last_page ?? 1"></span>
                </span>
                
                <button @click="nextPage()" 
                        :disabled="!vocabPagination || vocabPagination.current_page >= vocabPagination.last_page"
                        class="px-3 py-1.5 rounded-md transition-colors disabled:opacity-50 disabled:cursor-not-allowed" style="background-color: #253045; color: #cbd5e1; border: 1px solid #334155;">
                    Sau
                </button>
            </div>
        </div>

    </div>
</template>
