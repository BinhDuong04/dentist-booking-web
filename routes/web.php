<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\Auth\ForgotPasswordOtpController;

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');

    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

    Route::get('/auth/google/redirect', [SocialAuthController::class, 'redirectGoogle'])->name('google.redirect');
    Route::get('/auth/google/callback', [SocialAuthController::class, 'callbackGoogle'])->name('google.callback');

    Route::get('/forgot-password', [ForgotPasswordOtpController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordOtpController::class, 'sendOtp'])->name('password.email.otp');

    Route::get('/verify-otp', [ForgotPasswordOtpController::class, 'showOtpForm'])->name('password.otp.form');
    Route::post('/verify-otp', [ForgotPasswordOtpController::class, 'verifyOtp'])->name('password.otp.verify');
    Route::post('/resend-otp', [ForgotPasswordOtpController::class, 'resendOtp'])->name('password.otp.resend');

    Route::get('/reset-password-otp', [ForgotPasswordOtpController::class, 'showResetForm'])->name('password.reset.form');
    Route::post('/reset-password-otp', [ForgotPasswordOtpController::class, 'resetPassword'])->name('password.update.otp');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});