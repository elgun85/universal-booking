<?php

namespace App\Filament\Resources\BusinessSettings\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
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
                    ->formatStateUsing(fn(string $state) => $state)
                    ->sortable()
                    ->searchable(),

                TextColumn::make('setting_value')
                    ->label(__('resource.value'))
                    ->state(fn($record): string => match ($record->key) {
                        'online_booking_enabled',
                        'auto_confirm_appointments' => ($record->value['enabled'] ?? false)
                            ? __('resource.yes')
                            : __('resource.no'),
                        'booking_advance_days' => ($record->value['days'] ?? '-') . ' ' . __('resource.days'),
                        'cancellation_notice_hours' => ($record->value['hours'] ?? '-') . ' ' . __('resource.hours'),
                        default => '-',
                    }),

            ])
            ->filters([
                SelectFilter::make('business_profile_id')
                    ->label(__('resource.business.modelLabel'))
                    ->relationship('businessProfile', 'name')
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
