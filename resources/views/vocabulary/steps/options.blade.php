{{-- ═══════════════════════════════════════════
     STEP: options
     Menu chức năng: Thêm từ / Xem danh sách / Bài tập / AI
     Thêm chức năng mới: copy một <button> block vào đây
══════════════════════════════════════════ --}}
<template x-if="currentStep === 'options'">
    <div class="max-w-6xl mx-auto mt-2 p-3 md:p-4 animate-fade-in-up">
        
        <div class="mb-4 md:mb-6 text-center">
            <h1 class="text-2xl md:text-3xl font-extrabold text-white tracking-tight">Học Từ Vựng Tiếng Anh</h1>
            <p class="text-slate-400 mt-2 text-sm md:text-base font-medium">Chọn một hoạt động để bắt đầu hành trình học tập của bạn</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">

            {{-- Thêm từ thủ công --}}
            <button @click="showAddModal = true"
                    class="group relative overflow-hidden rounded-xl border border-slate-600/50 hover:border-slate-500 transition-all duration-300 hover:shadow-lg flex flex-col">
                <div class="h-80 flex items-center justify-center overflow-hidden rounded-t-xl">
                    <img src="/pictures/thêm từ.png" alt="Thêm từ mới" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                <div class="flex-grow p-6 bg-[#111827] rounded-b-xl">
                    <h3 class="text-base md:text-lg font-bold text-white mb-2">Thêm Từ Mới</h3>
                    <p class="text-xs md:text-sm text-slate-400 font-medium">Nhập từ vựng, nghĩa và ví dụ một cách thủ công.</p>
                </div>
            </button>

            {{-- Trợ lý AI --}}
            <button @click="showAiModal = true"
                    class="group relative overflow-hidden rounded-xl border border-slate-600/50 hover:border-slate-500 transition-all duration-300 hover:shadow-lg flex flex-col">
                <div class="h-80 flex items-center justify-center overflow-hidden rounded-t-xl">
                    <img src="/pictures/trợ lý AI.png" alt="Trợ lý AI" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                <div class="flex-grow p-6 bg-[#111827] rounded-b-xl">
                    <h3 class="text-base md:text-lg font-bold text-white mb-2">Trợ Lý AI</h3>
                    <p class="text-xs md:text-sm text-slate-400 font-medium">Quét văn bản hoặc hình ảnh để trích xuất từ vựng tự động.</p>
                </div>
            </button>

            {{-- Luyện điền từ --}}
            <button @click="startFillExercise()"
                    class="group relative overflow-hidden rounded-xl border border-slate-600/50 hover:border-slate-500 transition-all duration-300 hover:shadow-lg flex flex-col">
                <div class="h-80 flex items-center justify-center overflow-hidden rounded-t-xl">
                    <img src="/pictures/bài tập điền từ.png" alt="Luyện điền từ" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                <div class="flex-grow p-6 bg-[#111827] rounded-b-xl">
                    <h3 class="text-base md:text-lg font-bold text-white mb-2">Luyện Điền Từ</h3>
                    <p class="text-xs md:text-sm text-slate-400 font-medium">Kiểm tra khả năng ghi nhớ cách viết và chính tả.</p>
                </div>
            </button>

            {{-- Trắc nghiệm --}}
            <button @click="startMcqExercise()"
                    class="group relative overflow-hidden rounded-xl border border-slate-600/50 hover:border-slate-500 transition-all duration-300 hover:shadow-lg flex flex-col">
                <div class="h-80 flex items-center justify-center overflow-hidden rounded-t-xl">
                    <img src="/pictures/bài tập trắc nghiệm.png" alt="Trắc nghiệm" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                <div class="flex-grow p-6 bg-[#111827] rounded-b-xl">
                    <h3 class="text-base md:text-lg font-bold text-white mb-2">Trắc Nghiệm</h3>
                    <p class="text-xs md:text-sm text-slate-400 font-medium">Rèn luyện phản xạ nhanh với 4 phương án lựa chọn.</p>
                </div>
            </button>

            {{-- Luyện nghe --}}
            <button @click="openListeningModal()"
                    class="group relative overflow-hidden rounded-xl border border-slate-600/50 hover:border-slate-500 transition-all duration-300 hover:shadow-lg flex flex-col">
                <div class="h-80 flex items-center justify-center overflow-hidden rounded-t-xl">
                    <img src="/pictures/Luyện nghe.png" alt="Luyện nghe" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                <div class="flex-grow p-6 bg-[#111827] rounded-b-xl">
                    <h3 class="text-base md:text-lg font-bold text-white mb-2">Luyện Nghe</h3>
                    <p class="text-xs md:text-sm text-slate-400 font-medium">Nghe đọc tự động và luyện phát âm theo danh sách.</p>
                </div>
            </button>

            {{-- Quản lý từ vựng --}}
            <button @click="loadList()"
                    class="group relative overflow-hidden rounded-xl border border-slate-600/50 hover:border-slate-500 transition-all duration-300 hover:shadow-lg flex flex-col">
                <div class="h-80 flex items-center justify-center overflow-hidden rounded-t-xl">
                    <img src="/pictures/quản lý từ vựng.png" alt="Quản lý từ vựng" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                <div class="flex-grow p-6 bg-[#111827] rounded-b-xl">
                    <h3 class="text-base md:text-lg font-bold text-white mb-2">Quản Lý Từ Vựng</h3>
                    <p class="text-xs md:text-sm text-slate-400 font-medium">Xem lại, chỉnh sửa hoặc xóa danh sách từ đã lưu.</p>
                </div>
            </button>

            {{-- Luyện Viết --}}
            <button @click="window.dispatchEvent(new CustomEvent('navigate-to', { detail: { step: 'writing' } }))"
                    class="group relative overflow-hidden rounded-xl border border-slate-600/50 hover:border-slate-500 transition-all duration-300 hover:shadow-lg flex flex-col">
                <div class="h-80 flex items-center justify-center overflow-hidden rounded-t-xl">
                    <img src="/pictures/luyện viết.png" alt="Luyện Viết" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                <div class="flex-grow p-6 bg-[#111827] rounded-b-xl">
                    <h3 class="text-base md:text-lg font-bold text-white mb-2">Luyện Viết</h3>
                    <p class="text-xs md:text-sm text-slate-400 font-medium">Điền từ vào chỗ trống dựa trên nội dung đã nghe hoặc tự tạo.</p>
                </div>
            </button>

        </div> 
    </div>
</template>
