<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicAccessController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::prefix('/')->middleware('auth', 'verified')->group(function () {
    Route::get('', [PublicAccessController::class, 'home'])->name('home');
    Route::get('cart', [PublicAccessController::class, 'cart'])->name('cart');
    Route::get('favourites', [PublicAccessController::class, 'favourites'])->name('favourites');
    Route::get('notification', [PublicAccessController::class, 'notification'])->name('notification');

    Route::prefix('profile')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/auth.php';
