<?php

namespace App\Filament\Seller\Pages;

use Filament\Auth\Pages\EditProfile;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class SellerProfile extends EditProfile
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Akun')
                    ->schema([
                        TextInput::make('username')
                            ->label('Username')
                            ->required()
                            ->alphaDash()
                            ->dehydrateStateUsing(fn (?string $state): ?string => $state ? Str::lower($state) : null)
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        $this->getNameFormComponent(),
                        $this->getEmailFormComponent(),
                        TextInput::make('address')
                            ->label('Alamat')
                            ->maxLength(1000),
                    ]),

                Section::make('Ubah Password')
                    ->description('Kosongkan jika tidak ingin mengubah password.')
                    ->schema([
                        $this->getCurrentPasswordFormComponent(),
                        $this->getPasswordFormComponent(),
                        $this->getPasswordConfirmationFormComponent(),
                    ]),
            ]);
    }
}
