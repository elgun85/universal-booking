<?php

namespace App\Filament\Resources\BusinessSettings\Schemas;

use App\Filament\Resources\BusinessProfiles\RelationManagers\BusinessSettingsRelationManager;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class BusinessSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('business_profile_id')
                    ->label(__('resource.business.modelLabel'))
                    ->relationship('businessProfile', 'name')
                    ->hiddenOn(BusinessSettingsRelationManager::class),


                Select::make('key')
                    ->label(__('resource.setting'))
                    ->options([
                        "online_booking_enabled" =>  __('resource.business_settings.online_booking_enabled'),
                        "auto_confirm_appointments" => __('resource.business_settings.auto_confirm_appointments'),
                        "booking_advance_days" => __('resource.business_settings.booking_advance_days'),
                        "cancellation_notice_hours" => __('resource.business_settings.cancellation_notice_hours'),
                    ])
                    ->required()
                    ->live()
                    ->disabledOn('edit')
                      ->unique(
                        ignoreRecord: true,
                        modifyRuleUsing: fn (Unique $rule, $livewire, $get) => $rule->where(
                            'business_profile_id',
                            $livewire instanceof RelationManager
                                ? $livewire->getOwnerRecord()->getKey()
                                : $get('business_profile_id'),
                        ),
                    )
                // ->disabled(fn (string $operation): bool => $operation === 'edit')
                ,

                Toggle::make('value.enabled')
                    ->label(__('resource.enabled'))
                    ->required()
                    ->visible(fn($get) => in_array($get('key'), ['online_booking_enabled', 'auto_confirm_appointments'])),

                TextInput::make('value.days')
                    ->label(__('resource.maximum_advance_booking'))
                    ->minValue(1)
                    ->numeric()
                    ->integer()
                    ->required()
                    ->suffix(__('resource.days'))
                    ->visible(fn($get) => $get('key') === 'booking_advance_days'),

                TextInput::make('value.hours')
                    ->label(__('resource.cancellation_notice'))
                    ->minValue(0)
                    ->suffix(__('resource.hours'))
                    ->numeric()
                    ->required()
                    ->visible(fn($get) => $get('key') === 'cancellation_notice_hours'),

            ]);
    }
}
