<?php

use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Auth\EmailVerificationController;
use App\Http\Controllers\Api\WritingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public API (No token required)
|--------------------------------------------------------------------------
*/
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

Route::get('/auth/google', [AuthController::class, 'redirectToGoogle']);

Route::post('/email/verification-notification', [EmailVerificationController::class, 'sendVerificationEmail']);

/*
|--------------------------------------------------------------------------
| Protected API (JWT required)
|--------------------------------------------------------------------------
*/
Route::middleware(['jwt.web'])->group(function () {

    Route::get('/debug/test-auth', function (\Illuminate\Http\Request $request) {
        return response()->json([
            'auth_check' => \Illuminate\Support\Facades\Auth::check(),
            'auth_user' => \Illuminate\Support\Facades\Auth::user() ? true : false,
            'has_cookie' => $request->cookie('jwt_access_token') ? true : false,
        ]);
    });

    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::post('/auth/refresh', [AuthController::class, 'refresh'])->middleware('throttle:5,1');
    Route::get('/auth/me', [AuthController::class, 'me']);

    Route::get('/email/verify-status', [EmailVerificationController::class, 'status']);

    /*
    |--------------------------------------------------------------------------
    | Module Routes
    |--------------------------------------------------------------------------
    */
    require __DIR__ . '/api/english.php';
    require __DIR__ . '/api/chinese.php';

    /*
    |--------------------------------------------------------------------------
    | Admin API Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/stats/overview', [\App\Http\Controllers\Api\Admin\AdminStatsController::class, 'overview']);
        Route::get('/stats/user-growth', [\App\Http\Controllers\Api\Admin\AdminStatsController::class, 'userGrowth']);
        Route::get('/stats/activities', [\App\Http\Controllers\Api\Admin\AdminStatsController::class, 'activities']);
    });
});