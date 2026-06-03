<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AppController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\VocabularyController;
use App\Http\Controllers\WebAuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Pages
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', fn() => view('pages.about'))->name('about');
Route::get('/pricing', fn() => view('pages.pricing'))->name('pricing');

/*
|--------------------------------------------------------------------------
| Guest Authentication Pages
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', fn() => view('auth.login'))->name('login');
    Route::get('/register', fn() => view('auth.register'))->name('register');
    Route::get('/forgot-password', fn() => redirect()->route('login'))->name('password.request');
});

Route::post('/login', [WebAuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Google OAuth (Web Session Flow)
|--------------------------------------------------------------------------
*/
Route::get('/auth/google', function () {
    $url = \Laravel\Socialite\Facades\Socialite::driver('google')->stateless()->redirect()->getTargetUrl();
    return redirect($url);
})->name('auth.google');

Route::get('/api/auth/google/callback', [WebAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

/*
|--------------------------------------------------------------------------
| Email Verification
|--------------------------------------------------------------------------
*/
Route::get('/api/email/verify/{id}/{hash}', [\App\Http\Controllers\Api\Auth\EmailVerificationController::class, 'verify'])
    ->middleware(['signed'])
    ->name('verification.verify');

/*
|--------------------------------------------------------------------------
| Authenticated App Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('app')->name('app.')->group(function () {
    Route::get('/', [AppController::class, 'index'])->name('index');
    Route::get('/english', [AppController::class, 'english'])->name('english');
    Route::get('/chinese', [AppController::class, 'chinese'])->name('chinese');
    Route::get('/profile', [AppController::class, 'profile'])->name('profile');
    Route::get('/vocabulary', [VocabularyController::class, 'index'])->name('vocabulary.index');
});

/*
|--------------------------------------------------------------------------
| Admin Routes (Session + Permission)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::middleware('permission:view admin dashboard')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/stats', [AdminController::class, 'stats'])->name('stats');
    });

    Route::middleware('permission:manage users')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });

    Route::middleware('permission:manage content')->group(function () {
        Route::get('/content', [ContentController::class, 'index'])->name('content.index');
    });

    Route::middleware('permission:manage roles')->group(function () {
        Route::resource('roles', \App\Http\Controllers\Admin\RoleController::class)->except(['show']);
    });
});