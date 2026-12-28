<?php

namespace App\Filament\Resources\BusinessProfiles\RelationManagers;

use App\Filament\Resources\BusinessSettings\Schemas\BusinessSettingForm;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BusinessSettingsRelationManager extends RelationManager
{
    protected static string $relationship = 'businessSettings';

    public function form(Schema $schema): Schema
    {

        return BusinessSettingForm::configure($schema);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('key')
            ->columns([
                TextColumn::make('key')
                    ->label(__('resource.setting'))
                    ->formatStateUsing(fn($state) => __('resource.business_settings.' . $state))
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
                //
            ])
            ->headerActions([
                CreateAction::make(),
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
