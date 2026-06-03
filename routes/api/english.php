<?php

use App\Http\Controllers\Api\English\VocabularyController;
use App\Http\Controllers\Api\English\ExerciseController;
use App\Http\Controllers\Api\ListeningController;
use App\Http\Controllers\Api\DictionaryController;
use App\Http\Controllers\Api\WritingController;
use Illuminate\Support\Facades\Route;

// ── Vocabulary routes (cần permission tương ứng) ─────────────────
Route::middleware(['permission:view vocabulary'])->group(function () {
    Route::get('vocabularies', [VocabularyController::class, 'index']);
    Route::get('vocabularies/{id}', [VocabularyController::class, 'show']);
    Route::get('quiz/random', [VocabularyController::class, 'getRandomQuiz']);
});

Route::middleware(['permission:create vocabulary'])->group(function () {
    Route::post('vocabularies', [VocabularyController::class, 'store']);
    Route::post('vocabularies/bulk', [VocabularyController::class, 'storeBulk']);
    Route::post('vocabularies/extract', [VocabularyController::class, 'extractVocab']);
    Route::post('vocabularies/extract-image', [VocabularyController::class, 'extractVocabFromImage']);
});

Route::middleware(['permission:edit vocabulary'])->group(function () {
    Route::put('vocabularies/{id}', [VocabularyController::class, 'update']);
    Route::patch('vocabularies/{id}', [VocabularyController::class, 'update']);
    Route::post('vocabularies/update-pronunciation', [VocabularyController::class, 'updatePronunciation']);
});

Route::middleware(['permission:delete vocabulary'])->group(function () {
    Route::delete('vocabularies/bulk-delete', [VocabularyController::class, 'destroyBulk']);
    Route::delete('vocabularies/{id}', [VocabularyController::class, 'destroy']);
});

// ── Exercise routes ─────────────────────────────────────────────
Route::middleware(['permission:do exercise'])->group(function () {
    Route::post('exercises/generate', [ExerciseController::class, 'generate']);
    // Nộp bài (LẦN ĐẦU ghi DB)
    Route::post('exercises/submit', [ExerciseController::class, 'submit']);
});

Route::middleware(['permission:view exercise history'])->group(function () {
    Route::get('exercises/history', [ExerciseController::class, 'history']);
    Route::get('exercises/{sessionId}', [ExerciseController::class, 'view']);
    Route::get('exercises/{sessionId}/questions', [ExerciseController::class, 'getSessionQuestions']);
    Route::get('exercises/{sessionId}/versions', [ExerciseController::class, 'getVersions']);
});

Route::middleware(['permission:clear exercise history'])->group(function () {
    Route::delete('exercises/history/clear', [ExerciseController::class, 'clearHistory']);
});

// ── Dictionary routes ───────────────────────────────────────────
Route::middleware(['permission:lookup dictionary'])->group(function () {
    Route::get('dictionary/lookup/{word}', [DictionaryController::class, 'lookup']);
});

// ── Listening routes ────────────────────────────────────────────
Route::middleware(['permission:view listening'])->group(function () {
    Route::get('listening/lessons', [ListeningController::class, 'getLessons']);
    Route::get('listening/lesson/{id}', [ListeningController::class, 'getLesson']);
    Route::get('listening/topics', [ListeningController::class, 'getTopics']);
});

Route::middleware(['permission:create listening'])->group(function () {
    Route::post('listening/save', [ListeningController::class, 'saveLesson']);
    Route::post('listening/topics', [ListeningController::class, 'saveTopic']);
});

Route::middleware(['permission:edit listening'])->group(function () {
    Route::put('listening/lesson/{id}', [ListeningController::class, 'updateLesson']);
    Route::patch('listening/meaning/{id}', [ListeningController::class, 'updateMeaning']);
    Route::delete('listening/meaning/{id}', [ListeningController::class, 'deleteMeaning']);
});

Route::middleware(['permission:delete listening'])->group(function () {
    Route::delete('listening/lesson/{id}', [ListeningController::class, 'deleteLesson']);
    Route::delete('listening/topic/{id}', [ListeningController::class, 'deleteTopic']);
});

// ── Writing routes (Luyện viết) ───────────────────────────────────
Route::middleware(['permission:do writing'])->prefix('writing')->name('writing.')->group(function () {
    Route::get('lessons', [WritingController::class, 'lessons']);
    Route::get('topics', [WritingController::class, 'topics']);
    Route::post('start', [WritingController::class, 'start']);
    Route::post('start-free', [WritingController::class, 'startFree']);
    Route::post('submit', [WritingController::class, 'submit']);
    Route::get('history', [WritingController::class, 'history']);
    Route::get('session/{id}', [WritingController::class, 'show']);
    Route::post('history/clear', [WritingController::class, 'clearHistory']);
});
