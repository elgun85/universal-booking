<?php

namespace App\Filament\Resources\ServiceCategories\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ServiceCategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('resource.name'))
                    ->sortable()
                    ->searchable(),

                TextColumn::make('parent.name')
                    ->label(__('resource.parent_category'))
                    ->sortable()
                    ->counts('services'),

                TextColumn::make('sort_order')
                    ->label(__('resource.sort_order'))
                    ->sortable(),

                ToggleColumn::make('is_active')
                    ->label('is_active'),


            ])->defaultSort('sort_order')
            ->filters([
                TernaryFilter::make('is_active')->label(__('resource.is_active')),
                SelectFilter::make('parent.name')->label(__('resource.parent_category')),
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
