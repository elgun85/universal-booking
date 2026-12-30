<?php

namespace App\Filament\Resources\Services\Schemas;

use App\Models\Service;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label(__('resource.name'))
                    ->maxLength(150)
                    ->required(),

                Select::make('category_id')
                    ->label(__('resource.serviceCategory.modelLabel'))
                    ->relationship(
                        'category',
                        'name',
                        modifyQueryUsing: fn(Builder $query, ?Service $record) => $query->where(
                            fn(Builder $q) => $q
                                ->where('is_active', true)
                                ->when($record?->category_id, fn(Builder $q, $id) => $q->orWhere('id', $id))
                        ),
                    )
                    ->searchable()
                    ->preload(),
                TextInput::make('price')
                    ->label(__('resource.price'))
                    ->placeholder(0)
                    ->numeric()
                    ->minValue(0),

                TextInput::make('duration')
                    ->label(__('resource.duration'))
                    ->minValue(1)
                    ->integer()
                    ->suffix(__('resource.minutes')),

                TextInput::make('buffer_before')
                    ->label(__('resource.buffer_before'))
                    ->integer()
                    ->suffix(__('resource.minutes'))
                    ->minValue(0)
                    ->placeholder(0),

                TextInput::make('buffer_after')
                    ->label(__('resource.buffer_after'))
                    ->integer()
                    ->suffix(__('resource.minutes'))
                    ->minValue(0)
                    ->placeholder(0),

                Select::make('staff')
                    ->label(__('resource.staff_members'))
                    ->relationship('staff', 'name')
                    ->multiple()
                    ->preload()
                    ->searchable(),

                Toggle::make('is_active')
                    ->label(__('resource.is_active'))
                    ->default(true),

                Textarea::make('description')
                    ->label(__('resource.description'))
                    ->maxLength(300)
                    ->columnSpanFull(),




            ]);
    }
}
