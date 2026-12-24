<?php

namespace App\Filament\Resources\BusinessProfiles\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BusinessProfilesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo')
                    ->label(__('resource.logo'))
                    ->disk('public')
                    ->circular()
                    ->url(fn($record) => $record->logo ? asset('storage/' . $record->logo) : null)
                    ->openUrlInNewTab()
                    ->size(50),

                TextColumn::make('name')
                    ->label(__('resource.name'))
                    ->copyable()
                    ->sortable()
                    ->searchable(),

                TextColumn::make('business_type')
                    ->label(__('resource.business_type'))
                    ->sortable()
                    ->searchable(),

                TextColumn::make('address')
                    ->label(__('resource.address'))
                    ->copyable()
                    ->searchable(),

                TextColumn::make('email')
                    ->label(__('resource.email'))
                    ->copyable()
                    ->searchable(),

                TextColumn::make('phone')
                    ->label(__('resource.phone'))
                    ->copyable()
                    ->searchable(),

                TextColumn::make('website')
                    ->label(__('resource.website'))
                    ->copyable()
                    ->searchable(),

                TextColumn::make('timezone')
                    ->label(__('resource.timezone'))
                    ->searchable(),

                TextColumn::make('currency')
                    ->label(__('resource.currency'))
                    ->searchable(),

                TextColumn::make('locale')
                    ->label(__('resource.locale'))
                    ->searchable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
