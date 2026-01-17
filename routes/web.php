<?php

use App\Http\Controllers\ProfileController;
use App\Modules\Module1_UP\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Auth check endpoint for session validation (used by JavaScript)
Route::get('/auth/check', function () {
    return response()->json(['authenticated' => Auth::check()]);
})->name('auth.check');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'account.active', 'password.changed', 'prevent.back'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| UP Module Routes (User Profile) - Module 1
|--------------------------------------------------------------------------
*/

// Login route - accessible always (destroys session if authenticated)
Route::get('login', [UserController::class, 'showLoginForm'])->name('login');
Route::post('login', [UserController::class, 'login'])->middleware('guest');

// Register routes - guest only
Route::middleware('guest')->group(function () {
    Route::get('register', [UserController::class, 'showRegisterForm'])->name('register');
    Route::post('register', [UserController::class, 'register']);
});

// Pending approval page (accessible by pending users)
Route::middleware(['auth', 'prevent.back'])->group(function () {
    Route::get('/pending', [UserController::class, 'showPending'])->name('pending');
    Route::post('logout', [UserController::class, 'logout'])->name('logout');
});

// Password change (for first login, before account.active check)
Route::middleware(['auth', 'account.active', 'prevent.back'])->group(function () {
    Route::get('/change-password', [UserController::class, 'showChangePassword'])->name('change-password');
    Route::post('/change-password', [UserController::class, 'changePassword'])->name('change-password.update');
});

// Protected routes (active users with changed password)
Route::middleware(['auth', 'account.active', 'password.changed', 'prevent.back'])->group(function () {
    // Profile routes
    Route::get('/profile', [UserController::class, 'showProfile'])->name('profile.show');
    Route::get('/profile/edit', [UserController::class, 'showEditProfile'])->name('profile.edit');
    Route::patch('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
    
    // Keep Breeze's profile destroy route working
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Manager-only routes
Route::middleware(['auth', 'account.active', 'password.changed', 'manager', 'prevent.back'])->prefix('manager')->group(function () {
    Route::get('/pending-users', [UserController::class, 'pendingUsers'])->name('manager.pending-users');
    Route::post('/approve/{UserID}', [UserController::class, 'approveUser'])->name('manager.approve');
});

// Include remaining Breeze auth routes (password reset, email verification, etc.)
require __DIR__.'/auth.php';
