<?php

namespace App\Filament\Resources\BusinessSettings;

use App\Filament\Resources\BusinessSettings\Pages\CreateBusinessSetting;
use App\Filament\Resources\BusinessSettings\Pages\EditBusinessSetting;
use App\Filament\Resources\BusinessSettings\Pages\ListBusinessSettings;
use App\Filament\Resources\BusinessSettings\Schemas\BusinessSettingForm;
use App\Filament\Resources\BusinessSettings\Tables\BusinessSettingsTable;
use App\Models\BusinessSetting;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class BusinessSettingResource extends Resource
{
    public static function getNavigationGroup(): string
    {
        return __('resource.navigationGroup.business');
    }

    public  static function getNavigationLabel(): string
    {
        return __('resource.businessSetting.navigationLabel');
    }

    public  static function getModelLabel(): string
    {
        return __('resource.businessSetting.modelLabel');
    }

    public  static function getPluralModelLabel(): string
    {
        return __('resource.businessSetting.pluralModelLabel');
    }

    protected static ?string $model = BusinessSetting::class;


    public static function form(Schema $schema): Schema
    {
        return BusinessSettingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BusinessSettingsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBusinessSettings::route('/'),
            'create' => CreateBusinessSetting::route('/create'),
            'edit' => EditBusinessSetting::route('/{record}/edit'),
        ];
    }
}
