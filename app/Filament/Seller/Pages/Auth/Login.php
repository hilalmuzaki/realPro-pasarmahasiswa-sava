<?php

namespace App\Filament\Seller\Pages\Auth;

use App\Models\Seller;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Illuminate\Support\Facades\DB;
use SensitiveParameter;

class Login extends BaseLogin
{
    /**
     * Override the email field: ganti label & hilangkan validasi `email()`.
     * Field ini menerima username atau email.
     */
    protected function getEmailFormComponent(): Component
    {
        return TextInput::make('email')
            ->label('Username or email')
            ->required()
            ->autocomplete()
            ->autofocus();
    }

    /**
     * Override credentials: jika input berisi '@', coba login dengan email;
     * jika tidak, resolve email dulu dari username lalu kirim ke guard.
     */
    protected function getCredentialsFromFormData(#[SensitiveParameter] array $data): array
    {
        $login = $data['email'];

        // Cek apakah input terlihat seperti email
        $isEmail = str_contains($login, '@');

        if (!$isEmail) {
            // Cari email berdasarkan username
            $seller = Seller::where('username', $login)->first();
            $email = $seller?->email ?? $login; // fallback ke input asli agar tetap gagal validasi
        } else {
            $email = $login;
        }

        return [
            'email'    => $email,
            'password' => $data['password'],
        ];
    }
}
