<?php

namespace App\Filament\Seller\Pages;

use Filament\Auth\Pages\EditProfile;
use Filament\Facades\Filament;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use SensitiveParameter;

class SellerProfile extends EditProfile
{
    public function defaultForm(Schema $schema): Schema
    {
        return $schema
            ->model($this->getUser())
            ->operation('edit')
            ->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Account Information')
                    ->columns(2)
                    ->schema([
                        TextInput::make('username')
                            ->label('Username')
                            ->required()
                            ->alphaDash()
                            ->dehydrateStateUsing(fn (?string $state): ?string => $state ? Str::lower($state) : null)
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        $this->getNameFormComponent(),
                        $this->getEmailFormComponent()
                            ->columnSpanFull(),
                    ]),

                Section::make('Address')
                    ->columns(2)
                    ->schema([
                        TextInput::make('address_province')
                            ->label('Province')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('address_city')
                            ->label('City / Regency')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('address_district')
                            ->label('District')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('address_village')
                            ->label('Village / Sub-district')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('address_detail')
                            ->label('Address Details')
                            ->required()
                            ->maxLength(1000)
                            ->columnSpanFull(),
                        TextInput::make('latitude')
                            ->label('Latitude')
                            ->helperText('Enter latitude in decimal degrees.')
                            ->numeric()
                            ->minValue(-90)
                            ->maxValue(90)
                            ->required(),
                        TextInput::make('longitude')
                            ->label('Longitude')
                            ->helperText('Enter longitude in decimal degrees.')
                            ->numeric()
                            ->minValue(-180)
                            ->maxValue(180)
                            ->required(),
                    ]),

                Section::make('Change Password')
                    ->columns(2)
                    ->schema([
                        $this->getCurrentPasswordFormComponent()
                            ->columnSpanFull(),
                        $this->getPasswordFormComponent(),
                        $this->getPasswordConfirmationFormComponent(),
                    ]),
            ]);
    }

    protected function getPasswordFormComponent(): Component
    {
        return TextInput::make('password')
            ->label('New password')
            ->validationAttribute('new password')
            ->password()
            ->revealable(filament()->arePasswordsRevealable())
            ->rule(Password::default())
            ->showAllValidationMessages()
            ->autocomplete('new-password')
            ->dehydrated(fn (#[SensitiveParameter] $state): bool => filled($state))
            ->dehydrateStateUsing(fn (#[SensitiveParameter] $state): string => Hash::make($state))
            ->live(debounce: 500)
            ->same('passwordConfirmation');
    }

    protected function getPasswordConfirmationFormComponent(): Component
    {
        return TextInput::make('passwordConfirmation')
            ->label('Confirm password')
            ->validationAttribute('confirm password')
            ->password()
            ->autocomplete('new-password')
            ->revealable(filament()->arePasswordsRevealable())
            ->required(fn (Get $get): bool => filled($get('password')))
            ->dehydrated(false);
    }

    protected function getCurrentPasswordFormComponent(): Component
    {
        return TextInput::make('currentPassword')
            ->label('Current password')
            ->validationAttribute('current password')
            ->password()
            ->autocomplete('current-password')
            ->currentPassword(guard: Filament::getAuthGuard())
            ->revealable(filament()->arePasswordsRevealable())
            ->nullable()
            ->required(fn (Get $get): bool => filled($get('password')) || ($get('email') !== $this->getUser()->getAttributeValue('email')))
            ->dehydrated(false);
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $rawAddress = $data['address'] ?? null;

        if (is_string($rawAddress) && $rawAddress !== '') {
            $decoded = json_decode($rawAddress, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $data['address_province'] = $decoded['province'] ?? null;
                $data['address_city'] = $decoded['city'] ?? null;
                $data['address_district'] = $decoded['district'] ?? null;
                $data['address_village'] = $decoded['village'] ?? null;
                $data['address_detail'] = $decoded['detail'] ?? null;
            } else {
                $data['address_detail'] = $rawAddress;
            }
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(#[SensitiveParameter] array $data): array
    {
        $data['address'] = json_encode([
            'province' => $data['address_province'] ?? '',
            'city' => $data['address_city'] ?? '',
            'district' => $data['address_district'] ?? '',
            'village' => $data['address_village'] ?? '',
            'detail' => $data['address_detail'] ?? '',
        ], JSON_UNESCAPED_UNICODE);

        unset(
            $data['address_province'],
            $data['address_city'],
            $data['address_district'],
            $data['address_village'],
            $data['address_detail'],
        );

        return $data;
    }
}
