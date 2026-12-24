<?php

namespace App\Filament\Resources\BusinessProfiles\Schemas;

use Filament\Forms\Components\FileUpload;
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
                    ->maxLength(255)
                    ->url(),
                FileUpload::make('logo')
                    ->label(__('resource.logo'))
                    ->maxSize(40024)
                    ->disk('public')
                    ->directory('logos')
                    ->imageEditor()
                    ->reorderable()
                    ->openable()
                    ->deletable(true)
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/gif'])
                    ->placeholder(__('resource.noImage')),
                TextInput::make('timezone')
                    ->label(__('resource.timezone'))
                    ->maxLength(20),
                TextInput::make('currency')
                    ->label(__('resource.currency'))
                    ->maxLength(10),
                TextInput::make('locale')
                    ->label(__('resource.locale'))
                    ->maxLength(50),
                Textarea::make('description')
                    ->label(__('resource.description'))
                    ->maxLength(600)
                    ->columnSpanFull(),

            ]);
    }
}
