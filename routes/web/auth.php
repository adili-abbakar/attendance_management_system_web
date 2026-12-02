<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LockScreenController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\TwoFactorAuthController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'auth'], function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [LoginController::class, 'login'])->name('login');
        Route::post('/login', [LoginController::class, 'attemptLogin'])->name('login.attempt');

        Route::get('/register', [RegisterController::class, 'register'])->name('register');
        Route::post('/register', [RegisterController::class, 'register'])->name('register.attempt');

        Route::get('/forgot-password', [ForgotPasswordController::class, 'forgotPassword'])->name('forgot-password');

        Route::get('/reset-password/{token}', [ResetPasswordController::class, 'resetPassword'])->name('reset-password');

        Route::get('/lock-screen', [LockScreenController::class, 'lockScreen'])->name('lock-screen');
        Route::get('/two-factor-authentication', [TwoFactorAuthController::class, 'twoFactorAuth'])->name('two-factor-authentication');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [LoginController::class, 'attemptLogout'])->name('logout.attempt');
    });
});

// Standalone two-factor challenge (shown after a valid first factor).
Route::get('/two-factor-challenge', [TwoFactorAuthController::class, 'twoFactorAuth'])
    ->name('two-factor.challenge');