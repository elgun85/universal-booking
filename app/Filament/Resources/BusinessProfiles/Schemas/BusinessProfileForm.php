<?php

namespace App\Filament\Resources\BusinessProfiles\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BusinessProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label(__('resource.name'))
                    ->maxLength(255)
                    ->required(),
                TextInput::make('business_type')
                    ->label(__('resource.business_type'))
                    ->maxLength(255),

                TextInput::make('address')
                    ->label(__('resource.address'))
                    ->maxLength(255),
                TextInput::make('email')
                    ->label(__('resource.email'))
                    ->maxLength(255)
                    ->email(),
                TextInput::make('phone')
                    ->label(__('resource.phone'))
                    ->maxLength(255)
                    ->tel(),
                TextInput::make('website')
                    ->label(__('resource.website'))
                    ->maxLength(255),

                FileUpload::make('logo')
                    ->label(__('resource.logo'))
                    ->image()
                    ->maxSize(5120)
                    ->disk('public')
                    ->directory('logos')
                    ->visibility('public')
                    // ->imageEditor()
                    //->reorderable()
                    ->openable()
                    ->deletable(true)
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/gif'])
                    ->placeholder(__('resource.noImage')),


                Select::make('timezone')
                    ->options(array_combine(timezone_identifiers_list(), timezone_identifiers_list()))
                    ->searchable(),

                Select::make('currency')
                    ->label(__('resource.currency'))
                    ->options([
                        'AZN' => 'AZN',
                        'USD' => 'USD',
                        'EUR' => 'EUR',
                        'GBP' => 'GBP',
                        'TRY' => 'TRY',
                    ])
                    ->default('USD')
                    ->searchable()
                    ->native(false),

                Select::make('locale')
                    ->label(__('resource.locale'))
                    ->options([
                        'az' => 'Azərbaycan (az)',
                        'en' => 'English (en)',
                        'ru' => 'Русский (ru)',
                        'tr' => 'Türkçe (tr)',
                    ])
                    ->default('en')
                    ->searchable()
                    ->native(false)
                    ->required(),

                Textarea::make('description')
                    ->label(__('resource.description'))
                    ->maxLength(600)
                    ->columnSpanFull(),

            ]);
    }
}
