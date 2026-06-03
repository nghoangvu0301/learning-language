<?php

use Illuminate\Support\Facades\Route;

// ==================== CHINESE ROUTES ====================
// Note: Prefix 'chinese' is handled when required in api.php or it can be explicitly set here.
// But since the original file had Route::prefix('chinese')->group(...), we will keep that structure or let api.php do it.
// To be safe, let's keep the prefix here.

Route::prefix('chinese')->group(function () {
    // ── Vocabulary routes ───────────────────────────────────────────
    Route::middleware(['permission:view vocabulary'])->group(function () {
        Route::get('vocabularies', [\App\Http\Controllers\Api\Chinese\VocabularyChinaController::class, 'index']);
        Route::get('vocabularies/{id}', [\App\Http\Controllers\Api\Chinese\VocabularyChinaController::class, 'show']);
        Route::get('quiz/random', [\App\Http\Controllers\Api\Chinese\VocabularyChinaController::class, 'getRandomQuiz']);
    });
    
    Route::middleware(['permission:create vocabulary'])->group(function () {
        Route::post('vocabularies', [\App\Http\Controllers\Api\Chinese\VocabularyChinaController::class, 'store']);
        Route::post('vocabularies/bulk', [\App\Http\Controllers\Api\Chinese\VocabularyChinaController::class, 'storeBulk']);
        Route::post('vocabularies/extract', [\App\Http\Controllers\Api\Chinese\VocabularyChinaController::class, 'extractVocab']);
        Route::post('vocabularies/extract-image', [\App\Http\Controllers\Api\Chinese\VocabularyChinaController::class, 'extractVocabFromImage']);
    });
    
    Route::middleware(['permission:edit vocabulary'])->group(function () {
        Route::put('vocabularies/{id}', [\App\Http\Controllers\Api\Chinese\VocabularyChinaController::class, 'update']);
        Route::patch('vocabularies/{id}', [\App\Http\Controllers\Api\Chinese\VocabularyChinaController::class, 'update']);
    });
    
    Route::middleware(['permission:delete vocabulary'])->group(function () {
        Route::delete('vocabularies/bulk-delete', [\App\Http\Controllers\Api\Chinese\VocabularyChinaController::class, 'destroyBulk']);
        Route::delete('vocabularies/{id}', [\App\Http\Controllers\Api\Chinese\VocabularyChinaController::class, 'destroy']);
    });

    // ── Exercise routes ─────────────────────────────────────────────
    Route::middleware(['permission:do exercise'])->group(function () {
        Route::post('exercises/generate', [\App\Http\Controllers\Api\Chinese\ExerciseChinaController::class, 'generate']);
        Route::post('exercises/submit', [\App\Http\Controllers\Api\Chinese\ExerciseChinaController::class, 'submit']);
    });
    
    Route::middleware(['permission:view exercise history'])->group(function () {
        Route::get('exercises/history', [\App\Http\Controllers\Api\Chinese\ExerciseChinaController::class, 'history']);
        Route::get('exercises/{sessionId}', [\App\Http\Controllers\Api\Chinese\ExerciseChinaController::class, 'view']);
        Route::get('exercises/{sessionId}/questions', [\App\Http\Controllers\Api\Chinese\ExerciseChinaController::class, 'getSessionQuestions']);
        Route::get('exercises/{sessionId}/versions', [\App\Http\Controllers\Api\Chinese\ExerciseChinaController::class, 'getVersions']);
    });
    
    Route::middleware(['permission:clear exercise history'])->group(function () {
        Route::delete('exercises/history/clear', [\App\Http\Controllers\Api\Chinese\ExerciseChinaController::class, 'clearHistory']);
    });
});
