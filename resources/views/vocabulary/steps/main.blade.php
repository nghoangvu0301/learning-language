{{-- ══════════════════════════════════════════
     STEP: main
     Màn hình chào — nút "Quản Lý" duy nhất
══════════════════════════════════════════ --}}
<template x-if="currentStep === 'main'">
    <div class="mt-4">
        <button @click="currentStep = 'options'"
                class="group bg-pink-50 border-4 border-pink-200 p-10 rounded-[40px] shadow-[0_20px_50px_rgba(0,0,0,0.6)] hover:bg-pink-100 transition-all duration-300 flex flex-col items-center w-80">
            <span class="text-7xl mb-4 group-hover:scale-110 transition-transform">⚙️</span>
            <span class="text-2xl font-black text-pink-600 uppercase">Quản Lý</span>
        </button>
    </div>
</template>
