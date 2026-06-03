@extends('layouts.app')
 
@section('title', 'Tiếng Trung — Elite App')
 
@section('content')
<div x-data="chineseVocabManager()" 
     x-init="
         window.addEventListener('navigate-to', (e) => {
             if (e.detail && e.detail.step) {
                 currentStep = e.detail.step;
                 if (e.detail.step === 'list') loadList();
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
             'w-full items-start overflow-y-auto p-2 md:p-4 pt-2 md:pt-3': ['options', 'listening'].includes(currentStep),
             'w-full items-start overflow-y-auto p-4 md:p-6 pt-3 md:pt-4': ['exercise-options'].includes(currentStep),
             'w-full mx-auto items-stretch h-full overflow-hidden p-4 md:p-6 pt-3 md:pt-4': ['list', 'exercise-detail', 'exercise-history'].includes(currentStep),
             'max-w-3xl mx-auto items-stretch h-full overflow-hidden p-4 md:p-6 pt-3 md:pt-4': ['exercise-run', 'exercise-mcq-run', 'exercise-finished'].includes(currentStep)
         }">
        @include('chinese.steps.options')
        @include('chinese.steps.list')
        @include('chinese.steps.exercise-options')
        @include('chinese.steps.exercise-run')
        @include('chinese.steps.exercise-finished')
        @include('chinese.steps.exercise-history')
        @include('chinese.steps.exercise-detail')
        @include('chinese.steps.listening')
    </div>
 
    {{-- ── MODALS ─────────────────────────────────────────────────── --}}
    @include('chinese.modals.add-vocab')
    @include('chinese.modals.ai-extract')
 
</div>
@endsection
