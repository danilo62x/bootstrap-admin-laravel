<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PagesController;
use Illuminate\Support\Facades\Route;

// Public landing (no auth)
Route::get('/', [PagesController::class, 'landing'])->name('landing');

// Standalone public state pages
Route::get('/maintenance', [PagesController::class, 'maintenance'])->name('maintenance');
Route::get('/coming-soon', [PagesController::class, 'comingSoon'])->name('coming-soon');

// Public (guest)
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.email');

    Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected
Route::middleware('auth.mock')->group(function () {
    Route::get('/dashboard',     [PagesController::class, 'dashboard'])->name('dashboard');
    Route::get('/charts',        [PagesController::class, 'charts'])->name('charts');
    Route::get('/forms',         [PagesController::class, 'forms'])->name('forms');
    Route::get('/tables',        [PagesController::class, 'tables'])->name('tables');
    Route::get('/components',    [PagesController::class, 'components'])->name('components');
    Route::get('/ui-advanced',   [PagesController::class, 'uiAdvanced'])->name('ui-advanced');
    Route::get('/typography',    [PagesController::class, 'typography'])->name('typography');
    Route::get('/integrations',  [PagesController::class, 'integrations'])->name('integrations');
    Route::get('/profile',       [PagesController::class, 'profile'])->name('profile');
    Route::get('/pricing',       [PagesController::class, 'pricing'])->name('pricing');
    Route::get('/settings',      [PagesController::class, 'settings'])->name('settings');

    // Apps
    Route::get('/inbox',         [PagesController::class, 'inbox'])->name('inbox');
    Route::get('/file-manager',  [PagesController::class, 'fileManager'])->name('file-manager');
    Route::get('/gallery',       [PagesController::class, 'gallery'])->name('gallery');
    Route::get('/invoice',       [PagesController::class, 'invoice'])->name('invoice');
    Route::get('/billing',       [PagesController::class, 'billing'])->name('billing');
    Route::get('/documentation', [PagesController::class, 'documentation'])->name('documentation');
});

// Fallback 404
Route::fallback(fn () => response()->view('pages.not-found', [], 404));
