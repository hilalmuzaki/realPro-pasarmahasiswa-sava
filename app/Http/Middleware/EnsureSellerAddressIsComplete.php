<?php

namespace App\Http\Middleware;

use Closure;
use Filament\Notifications\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSellerAddressIsComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        $seller = Auth::guard('seller')->user();

        if (
            ! $seller
            || ! $seller->hasVerifiedEmail()
            || $seller->hasCompleteAddress()
            || $request->routeIs('filament.seller.auth.profile')
        ) {
            return $next($request);
        }

        Notification::make()
            ->title('You must enter your address first.')
            ->danger()
            ->duration(10000)
            ->send();

        return redirect()->route('filament.seller.auth.profile');
    }
}
