<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // ─── Services dùng chung ─────────────────────────────────────────
        $this->app->singleton(\App\Services\GeminiService::class);
        $this->app->singleton(\App\Services\Helpers\GeminiHelper::class);
        
        // ─── Exercise Services ───────────────────────────────────────────
        $this->app->singleton(\App\Services\Exercise\GuestKeyService::class);
        $this->app->singleton(\App\Services\Exercise\ExerciseSessionService::class);
        $this->app->singleton(\App\Services\Exercise\ExerciseScoringService::class);
        $this->app->singleton(\App\Services\Exercise\ExerciseHistoryService::class);
        $this->app->singleton(\App\Services\Exercise\ExercisePronunciationService::class);
        
        // ─── Vocabulary Services ─────────────────────────────────────────
        $this->app->singleton(\App\Services\Vocabularies\VocabularyService::class);
        $this->app->singleton(\App\Services\Vocabularies\VocabularyExtractService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 🔥 THÊM ĐOẠN NÀY ĐỂ ĐỊNH NGHĨA RATE LIMITER CHO API
        RateLimiter::for('api', function ($job) {
            return Limit::perMinute(60)->by($job->user()?->id ?: $job->ip());
        });
    }
}