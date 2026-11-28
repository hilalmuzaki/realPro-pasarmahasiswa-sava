<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PostForm
{
    // Categories sorted A-Z; sub-categories sorted A-Z with "Other" always last
    public const CATEGORIES = [
        'Electronics' => [
            'Accessories',
            'Desktop',
            'Smartphone',
            'Tablet',
            'Other',
        ],
        'Fashion' => [
            "Men's Clothing",
            "Women's Clothing",
            'Other',
        ],
        'Living' => [
            'Cooking Needs',
            'Furniture',
            'Other',
        ],
        'Personal Care' => [
            'Makeup',
            'Parfume',
            'Shower Needs',
            'Skincare',
            'Other',
        ],
    ];

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('title')
                    ->label('Title')
                    ->required()
                    ->maxLength(255)
                    ->live(debounce: 500)
                    ->afterStateUpdated(function ($state, callable $set, $get) {
                        if ($state && !$get('slug_manually_edited')) {
                            $set('slug', Str::slug($state));
                        }
                    })
                    ->columnSpanFull(),

                TextInput::make('slug')
                    ->label('Slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(table: 'posts', column: 'slug', ignoreRecord: true)
                    ->live()
                    ->afterStateUpdated(fn (callable $set) => $set('slug_manually_edited', true))
                    ->columnSpanFull(),

                TextInput::make('price')
                    ->label('Price')
                    ->required()
                    ->prefix('Rp')
                    ->live(debounce: 300)
                    ->afterStateUpdated(function ($state, callable $set) {
                        // Strip everything except digits
                        $digits = preg_replace('/[^0-9]/', '', (string) $state);
                        if ($digits !== '') {
                            // Format with dot as thousand separator (Indonesian style)
                            $set('price', number_format((int) $digits, 0, ',', '.'));
                        }
                    })
                    ->dehydrateStateUsing(fn ($state) => (int) preg_replace('/[^0-9]/', '', (string) $state))
                    ->formatStateUsing(fn ($state) => $state ? number_format((int) $state, 0, ',', '.') : ''),

                Select::make('category')
                    ->label('Category')
                    ->required()
                    ->options(array_combine(array_keys(self::CATEGORIES), array_keys(self::CATEGORIES)))
                    ->live()
                    ->afterStateUpdated(fn (callable $set) => $set('sub_category', null)),

                Select::make('sub_category')
                    ->label('Sub Category')
                    ->required()
                    ->options(function (callable $get) {
                        $category = $get('category');
                        if (!$category || !isset(self::CATEGORIES[$category])) {
                            return [];
                        }
                        $subs = self::CATEGORIES[$category];
                        return array_combine($subs, $subs);
                    })
                    ->columnSpan(1),

                Textarea::make('description')
                    ->label('Description')
                    ->required()
                    ->maxLength(5000)
                    ->columnSpanFull(),

                FileUpload::make('thumbnail')
                    ->label('Thumbnail (Main Photo)')
                    ->image()
                    ->required()
                    ->maxSize(10240)
                    ->acceptedFileTypes(['image/jpeg', 'image/jpg', 'image/png'])
                    ->disk('public')
                    ->directory('posts/thumbnails')
                    ->deleteUploadedFileUsing(function ($file) {
                        \Illuminate\Support\Facades\Storage::disk('public')->delete($file);
                    })
                    ->columnSpanFull(),

                FileUpload::make('photos')
                    ->label('Additional Photos (Max 4)')
                    ->image()
                    ->multiple()
                    ->maxFiles(4)
                    ->maxSize(10240)
                    ->acceptedFileTypes(['image/jpeg', 'image/jpg', 'image/png'])
                    ->disk('public')
                    ->directory('posts/photos')
                    ->deleteUploadedFileUsing(function ($file) {
                        \Illuminate\Support\Facades\Storage::disk('public')->delete($file);
                    })
                    ->columnSpanFull(),
            ]);
    }
}
