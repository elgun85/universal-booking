<?php

namespace App\Filament\Resources\BusinessHolidays\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class BusinessHolidayForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label(__('resource.name'))
                    ->maxLength(150)
                    ->required(),

                Grid::make(2)
                    ->schema([

                        DateTimePicker::make('start_at')
                            ->label(__('resource.start_at')),

                        DateTimePicker::make('end_at')
                            ->label(__('resource.end_at')),
                    ]),



                Textarea::make('description')
                    ->label(__('resource.description'))
                    ->columnSpanFull()
                    ->maxLength(400),
            ]);
    }
}
