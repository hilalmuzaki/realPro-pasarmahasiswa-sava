<?php

namespace App\Providers;

use App\Notifications\SellerVerifyEmail;
use Filament\Auth\Notifications\VerifyEmail as FilamentVerifyEmail;
use Illuminate\Contracts\Foundation\CachesRoutes;
use Illuminate\Filesystem\ServeFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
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

        // Fallback untuk file disk "public" jika junction/symlink public/storage tidak tersedia
        // (mis. pada flashdisk FAT32/exFAT atau folder Windows tanpa izin mklink), sambil tetap
        // mempertahankan signed URL untuk disk "local" (mis. preview upload sementara Livewire).
        $this->app->booted(function ($app) {
            if ($app instanceof CachesRoutes && $app->routesAreCached()) {
                return;
            }

            Route::get('/storage/{path}', function (Request $request, string $path) use ($app) {
                if (! $request->hasValidSignature() && ! str_contains($path, '..')) {
                    $publicDisk = Storage::disk('public');

                    if ($publicDisk->exists($path)) {
                        return $publicDisk->response($path);
                    }
                }

                return (new ServeFile(
                    'local',
                    config('filesystems.disks.local'),
                    $app->isProduction(),
                ))($request, $path);
            })->where('path', '.*')->name('storage.local');
        });
    }
}
