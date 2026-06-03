@extends('layouts.app')
 
@section('title', 'Tiếng Anh — Elite App')
 
@section('content')
{{-- 
    ════════════════════════════════════════════════════════════════
    ĐÂY LÀ TOÀN BỘ NỘI DUNG APP TIẾNG ANH CŨ
    Chỉ thay @extends('layouts.app') — mọi thứ bên trong giữ nguyên
    ════════════════════════════════════════════════════════════════ 
--}}
<div x-data="vocabManager()" 
     x-init="
         window.addEventListener('navigate-to', (e) => {
             if (e.detail && e.detail.step) {
                 currentStep = e.detail.step;
                 if (e.detail.step === 'list') loadList();
                 if (e.detail.step === 'writing') {
                     currentStep = 'writing-options';
                     writingStep = 'options';
                     resetWritingState();
                     loadWritingTopics();
                 }
             }
         });
     "
     class="relative transition-all duration-300 h-full overflow-hidden flex flex-col">
 
    {{-- ── DIALOGS DÙNG CHUNG ─────────────────────────────────────── --}}
    @include('vocabulary.components.toast')
    @include('vocabulary.components.confirm-dialog')
    @include('vocabulary.components.loading-dialog')
 
    {{-- ── NỘI DUNG THEO BƯỚC ─────────────────────────────────────── --}}
    <div class="w-full mx-auto flex flex-col transition-all duration-300 min-h-0 flex-1"
         :class="{
             'w-full items-start overflow-y-auto p-2 md:p-4 pt-2 md:pt-3': ['options', 'listening', 'writing-options', 'writing-history'].includes(currentStep),
             'w-full items-start overflow-y-auto p-4 md:p-6 pt-3 md:pt-4': ['exercise-options'].includes(currentStep),
             'w-full mx-auto items-stretch h-full overflow-hidden p-4 md:p-6 pt-3 md:pt-4': ['list', 'exercise-detail', 'exercise-history'].includes(currentStep),
             'w-full items-stretch h-full overflow-hidden p-4 md:p-6 pt-3 md:pt-4': ['exercise-run', 'exercise-mcq-run', 'exercise-finished', 'writing-run', 'writing-result'].includes(currentStep)
         }">
        @include('vocabulary.steps.options')
        @include('vocabulary.steps.list')
        @include('vocabulary.steps.exercise-options')
        @include('vocabulary.steps.exercise-run')
        @include('vocabulary.steps.exercise-mcq-run')
        @include('vocabulary.steps.exercise-finished')
        @include('vocabulary.steps.exercise-history')
        @include('vocabulary.steps.exercise-detail')
        @include('vocabulary.steps.listening')
        @include('vocabulary.steps.writing-options')
        @include('vocabulary.steps.writing-run')
        @include('vocabulary.steps.writing-result')
        @include('vocabulary.steps.writing-history')
    </div>
 
    {{-- ── MODALS ─────────────────────────────────────────────────── --}}
    @include('vocabulary.modals.add-vocab')
    @include('vocabulary.modals.ai-extract')
    @include('vocabulary.components.dictionary-modal')
 
</div>
@endsection