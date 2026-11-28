<?php

namespace App\Filament\Seller\Pages\Auth;

use App\Models\Seller;
use Filament\Auth\Pages\Register as BaseRegister;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use SensitiveParameter;

class Register extends BaseRegister
{
    /**
     * Override the form to inject the username field before the email field.
     */
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getNameFormComponent(),
                $this->getUsernameFormComponent(),
                $this->getEmailFormComponent(),
                $this->getPasswordFormComponent(),
                $this->getPasswordConfirmationFormComponent(),
            ]);
    }

    protected function getUsernameFormComponent(): Component
    {
        return TextInput::make('username')
            ->label('Username')
            ->required()
            ->alphaDash()
            ->dehydrateStateUsing(fn (?string $state): ?string => $state ? Str::lower($state) : null)
            ->maxLength(255)
            ->unique(Seller::class);
    }

    protected function handleRegistration(#[SensitiveParameter] array $data): Model
    {
        return Seller::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => $data['password'], // sudah di-hash oleh Filament form component
        ]);
    }

    protected function getUserModel(): string
    {
        return Seller::class;
    }
}
