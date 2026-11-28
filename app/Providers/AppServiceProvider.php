<?php

namespace App\Providers;

use App\Notifications\SellerVerifyEmail;
use Filament\Auth\Notifications\VerifyEmail as FilamentVerifyEmail;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Override Filament's queued VerifyEmail with a synchronous version
        // so email verification is sent immediately without needing a queue worker.
        $this->app->bind(FilamentVerifyEmail::class, SellerVerifyEmail::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);
    }
}
