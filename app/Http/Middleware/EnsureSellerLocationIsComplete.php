<?php

namespace App\Http\Middleware;

use Closure;
use Filament\Notifications\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSellerLocationIsComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        $seller = Auth::guard('seller')->user();

        if (
            ! $seller
            || ! $seller->hasVerifiedEmail()
            || $seller->hasCompleteLocation()
            || $request->routeIs('filament.seller.auth.profile')
        ) {
            return $next($request);
        }

        $message = filled($seller->address)
            ? 'You must enter your location coordinates first.'
            : 'You must enter your address first.';

        Notification::make()
            ->title($message)
            ->danger()
            ->duration(10000)
            ->send();

        return redirect()->route('filament.seller.auth.profile');
    }
}
