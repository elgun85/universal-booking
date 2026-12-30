<?php

namespace App\Filament\Resources\Staff\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class StaffTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('avatar')
                    ->label(__('resource.image'))
                    ->disk('public')
                    ->circular()
                    ->openUrlInNewTab()
                    ->url(fn($record) => $record->avatar ? asset('storage/' . $record->avatar) : null)
                    ->size(20),
                TextColumn::make('name')
                    ->label(__('resource.name'))
                    ->sortable()
                    ->searchable(),
                TextColumn::make('email')
                    ->label(__('resource.email'))
                    ->sortable()
                    ->searchable(),
                TextColumn::make('phone')
                    ->label(__('resource.phone'))
                    ->sortable()
                    ->searchable(),
                TextColumn::make('position')
                    ->label(__('resource.position'))
                    ->sortable()
                    ->searchable(),

                ToggleColumn::make('is_active')
                    ->label(__('resource.is_active')),




            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
