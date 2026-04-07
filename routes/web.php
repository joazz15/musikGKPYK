<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MusicController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ChatController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ====================================
// Root / redirect langsung ke login
// ====================================
Route::get('/', function () {
    return redirect()->route('login');
});

// ====================================
// Dashboard (hanya user terautentikasi & verified)
// ====================================
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// ====================================
// Routes admin (role: admin)
// ====================================
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', UserController::class);
    Route::post('/users/add-to-musik', [UserController::class, 'addToMusik'])->name('users.addToMusik');
});

// ====================================
// Routes musik (semua user terautentikasi)
// ====================================
Route::middleware('auth')->group(function () {
    Route::resource('musics', MusicController::class);
});

// ====================================
// Routes schedule (semua user terautentikasi)
// ====================================
Route::middleware('auth')->group(function () {
    Route::resource('schedules', ScheduleController::class);

    Route::get('/wl/{schedule}', [ScheduleController::class, 'selectSongs'])->name('wl.select');
    Route::post('/wl/{schedule}', [ScheduleController::class, 'updateSongs'])->name('wl.updateSongs');
});

// ====================================
// Routes profile (semua user terautentikasi)
// ====================================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ====================================
// Login & Logout
// ====================================
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

// Pilih role jika multi-role
Route::get('/login/select-role', [AuthenticatedSessionController::class, 'showSelectRole'])->name('login.select-role');
Route::post('/login/select-role', [AuthenticatedSessionController::class, 'storeSelectRole'])->name('login.select-role.store');

// ====================================
// Registrasi + OTP Verification
// ====================================
Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store']);
Route::get('/otp-verify/{user}', [RegisteredUserController::class, 'showOtpForm'])->name('otp.verify');
Route::post('/otp-verify/{user}', [RegisteredUserController::class, 'verifyOtp']);

// ====================================
// Routes Chat (semua user terautentikasi)
// ====================================
Route::middleware('auth')->group(function () {
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/fetch-notif', [ChatController::class, 'fetchNotifications'])->name('chat.fetch-notif');
    Route::post('/chat/send', [ChatController::class, 'sendMessage'])->name('chat.send');
    Route::middleware(['role:admin'])->delete('/chat/delete/{user}', [ChatController::class, 'deleteChat'])->name('chat.delete');
    Route::get('/chat/fetch/{user}', [ChatController::class, 'fetchMessages'])->name('chat.fetch');
});

// ====================================
// Save lokasi user saat login
// ====================================
Route::post('/save-location', [LocationController::class, 'store'])->middleware('auth');

// ====================================
// Auth routes tambahan (password reset, dll.)
// ====================================
require __DIR__.'/auth.php';