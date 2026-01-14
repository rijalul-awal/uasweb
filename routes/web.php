<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SleepJournalController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    // Redirect ke force-logout untuk memastikan fresh start
    return redirect('/force-logout');
});

// FORCE LOGOUT ROUTE - Tanpa middleware, bisa diakses siapa saja
Route::get('/force-logout', [AuthController::class, 'forceLogout'])->name('force.logout');

// Auth Routes - GET tidak pakai middleware (handle di controller)
// GET Login & Register - TANPA middleware guest
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('forgot.password.form');
Route::get('/verify-otp', [AuthController::class, 'showVerifyOtpForm'])->name('verify.otp.form');
Route::get('/reset-password', [AuthController::class, 'showResetPasswordForm'])->name('reset.password.form');

// Forgot Password & OTP - TANPA middleware (bisa diakses kapan saja)
Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot.password');
Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('verify.otp');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('reset.password');

// POST routes pakai middleware guest (hanya yang belum login bisa submit form)
Route::middleware('guest')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register'])->name('register');
});

// Token Checker (untuk testing OAuth2)
Route::get('/token-checker', function () {
    return view('token-checker');
})->name('token.checker');

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout.get');
    
    // User Management
    Route::resource('users', UserController::class);
    
    // Sleep Journal
    Route::resource('sleep-journal', SleepJournalController::class);
    
    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});
