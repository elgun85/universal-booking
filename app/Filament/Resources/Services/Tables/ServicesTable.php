<?php

namespace App\Filament\Resources\Services\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ServicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                ->label(__('resource.name'))
                ->sortable()
                ->searchable(),

                TextColumn::make('category.name')
                ->label(__('resource.serviceCategory.modelLabel'))
                ->sortable()
                ->searchable(),

                TextColumn::make('price')
                ->label(__('resource.price'))
                ->numeric(decimalPlaces: 2),

                TextColumn::make('duration')
                ->label(__('resource.duration'))
                ->suffix(' '.__('resource.minutes')),

                TextColumn::make('staff')
                ->label(__('resource.staff_members'))
                ->badge()
                ->limitList(3),

                ToggleColumn::make('is_active')
                ->label(__('resource.is_active')),


            ])
            ->filters([
                SelectFilter::make('category_id')
                ->relationship('category', 'name')
                ->label(__('resource.serviceCategory.modelLabel')),
                TernaryFilter::make('is_active')->label(__('resource.is_active')),
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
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
