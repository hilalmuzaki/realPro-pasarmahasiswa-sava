<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicAccessController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('', [PublicAccessController::class, 'home'])->name('home');
    Route::get('cart', [PublicAccessController::class, 'cart'])->name('cart');
    Route::get('favourites', [PublicAccessController::class, 'favourites'])->name('favourites');
    Route::get('search/suggestions', [PublicAccessController::class, 'searchSuggestions'])->name('search.suggestions');
    Route::get('search', [PublicAccessController::class, 'search'])->name('search');

    Route::prefix('profile')->group(function () {
        Route::get('', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('', [ProfileController::class, 'update'])->name('profile.update');
        Route::patch('address', [ProfileController::class, 'updateAddress'])->name('profile.address.update');
        Route::delete('', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });
});

Route::get('/posts/{post:slug}', [PostController::class, 'show'])->name('posts.show');

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/auth.php';
