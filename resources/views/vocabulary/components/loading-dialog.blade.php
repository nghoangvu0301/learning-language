{{-- ══════════════════════════════════════════
     COMPONENT: Loading Dialog
     Gọi: this.showLoading(title, message) / this.hideLoading()
══════════════════════════════════════════ --}}
<div x-show="loadingDialog.show"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     class="fixed inset-0 flex items-center justify-center z-[1001]"
     style="background-color: rgba(0,0,0,0.5); backdrop-filter: blur(4px);"
     x-cloak>

    <div class="w-16 h-16 border-4 border-indigo-200 border-t-indigo-600 rounded-full animate-spin"></div>
</div>
