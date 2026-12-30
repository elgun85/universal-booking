<?php

namespace App\Filament\Resources\BusinessHolidays\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BusinessHolidaysTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                ->label(__('resource.name'))
                ->copyable()
                ->sortable()
                ->searchable(),
                TextColumn::make('start_at')
                ->label(__('resource.start_at'))
                ->sortable()
                ->searchable(),
                TextColumn::make('end_at')
                ->label(__('resource.start_at'))
                ->sortable()
                ->searchable(),

            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
