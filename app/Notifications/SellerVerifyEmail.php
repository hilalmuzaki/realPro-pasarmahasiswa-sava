<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail as BaseVerifyEmail;

/**
 * Override Filament's queued VerifyEmail with a synchronous version.
 * Filament\Auth\Notifications\VerifyEmail implements ShouldQueue,
 * which means it needs a running queue worker. This non-queued version
 * sends the email immediately during the request.
 */
class SellerVerifyEmail extends BaseVerifyEmail
{
    public string $url;

    protected function verificationUrl($notifiable): string
    {
        return $this->url;
    }
}
