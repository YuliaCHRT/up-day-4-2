<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/login'));

Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',   [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register',[AuthController::class, 'register']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/book',      [BookingController::class, 'create'])->name('booking.create');
    Route::post('/book',     [BookingController::class, 'store'])->name('booking.store');
    Route::post('/review',   [ReviewController::class, 'store'])->name('review.store');
    Route::post('/logout',   [AuthController::class, 'logout'])->name('logout');

    Route::prefix('admin')->middleware('admin')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin.index');
        Route::patch('/booking/{id}/status', [AdminController::class, 'updateStatus'])->name('admin.update.status');
    });
});
