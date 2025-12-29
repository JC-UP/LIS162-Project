<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserTypeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BoardgameController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Public route
Route::get('/', function () {
    return view('welcome');
});

// Authenticated dashboard & profile
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin-only resource routes
#Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('usertypes', UserTypeController::class);
    Route::resource('users', UserController::class);
    Route::resource('boardgames', BoardgameController::class);
    Route::resource('inventories', InventoryController::class);
    Route::resource('borrowings', BorrowingController::class)
        ->except(['index']); // remove default index
#});

// Member borrowings
Route::middleware(['auth'])->group(function () {

    // Member: Request borrow
    Route::post('/borrowings/request/{inventory}', [BorrowingController::class, 'requestBorrow'])
        ->name('borrowings.request');

    // Admin: Approve borrowing
    Route::post('/borrowings/{borrowing}/approve', [BorrowingController::class, 'approve'])
        ->name('borrowings.approve');

    // Admin: Reject borrowing
    Route::post('/borrowings/{borrowing}/reject', [BorrowingController::class, 'reject'])
        ->name('borrowings.reject');

    // Admin: Return boardgame
    Route::post('/borrowings/{borrowing}/return', [BorrowingController::class, 'return'])
        ->name('borrowings.return');

    // Separate index for all users (clean borrowings list page)
    Route::get('/borrowings', [BorrowingController::class, 'index'])->name('borrowings.index');
});

require __DIR__.'/auth.php';