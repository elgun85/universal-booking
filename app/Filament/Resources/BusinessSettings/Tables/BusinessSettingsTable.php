<?php

namespace App\Filament\Resources\BusinessSettings\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BusinessSettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('businessProfile.name')
                ->label(__('resource.business.modelLabel'))
                ->sortable()
                ->searchable(),

                TextColumn::make('key')
                ->label(__('resource.setting'))
                ->formatStateUsing(fn (string $state) => $state )
                ->sortable()
                ->searchable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
