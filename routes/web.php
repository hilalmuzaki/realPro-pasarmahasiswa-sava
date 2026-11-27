<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicAccessController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::prefix('/')->middleware('auth')->group(function () {
    Route::get('', [PublicAccessController::class, 'home'])->name('home');
    Route::get('cart', [PublicAccessController::class, 'cart'])->name('cart');
    Route::get('favourites', [PublicAccessController::class, 'favourites'])->name('favourites');
    Route::get('notification', [PublicAccessController::class, 'notification'])->name('notification');
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
