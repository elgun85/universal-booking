<?php

namespace App\Filament\Resources\Staff\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class StaffForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label(__('resource.name'))
                    ->maxLength(150)
                    ->required(),
                TextInput::make('position')
                    ->label(__('resource.position'))
                    ->maxLength(150)
                   ,
                TextInput::make('email')
                    ->label(__('resource.email'))
                    ->maxLength(150)
                    ->email(),
                TextInput::make('phone')
                    ->label(__('resource.phone'))
                    ->maxLength(150)
                    ->tel(),

                    Select::make('user_id')
                    ->label(__('resource.user_id'))
                    ->relationship('user', 'name')
                    ->preload()
                    ->searchable()
                    ,
                    Select::make('services')
                    ->label(__('resource.services'))
                    ->relationship('services', 'name')
                    ->preload()
                    ->multiple()
                    ->searchable()
                    ,

                FileUpload::make('avatar')
                    ->label(__('resource.image'))
                    ->image()
                    ->directory('avatars')
                    ->disk('public')
                    ->visibility('public')
                    ->maxSize(5120)
                    ->openable()
                    ->deletable()
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/gif'])
                    ->placeholder(__('resource.noImage')),

                Toggle::make('is_active')
                    ->label(__('resource.is_active'))
                    ->default(true),

                Textarea::make('description')
                    ->label(__('resource.description'))
                    ->maxLength(500)
                    ->columnSpanFull(),



            ]);
    }
}
