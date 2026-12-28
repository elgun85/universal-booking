<?php

namespace App\Filament\Resources\BusinessProfiles;

use App\Filament\Resources\BusinessProfiles\Pages\CreateBusinessProfile;
use App\Filament\Resources\BusinessProfiles\Pages\EditBusinessProfile;
use App\Filament\Resources\BusinessProfiles\Pages\ListBusinessProfiles;
use App\Filament\Resources\BusinessProfiles\RelationManagers\BusinessSettingsRelationManager;
use App\Filament\Resources\BusinessProfiles\Schemas\BusinessProfileForm;
use App\Filament\Resources\BusinessProfiles\Tables\BusinessProfilesTable;
use App\Models\BusinessProfile;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class BusinessProfileResource extends Resource
{
    public static function getNavigationGroup(): string
    {
        return __('resource.navigationGroup.business');
    }


    public  static function getNavigationLabel(): string
    {
        return __('resource.business.navigationLabel');
    }

    public  static function getModelLabel(): string
    {
        return __('resource.business.modelLabel');
    }

    public  static function getPluralModelLabel(): string
    {
        return __('resource.business.pluralModelLabel');
    }

    protected static ?string $model = BusinessProfile::class;


    public static function form(Schema $schema): Schema
    {
        return BusinessProfileForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return
        
        BusinessProfilesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
           BusinessSettingsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBusinessProfiles::route('/'),
            'create' => CreateBusinessProfile::route('/create'),
            'edit' => EditBusinessProfile::route('/{record}/edit'),
        ];
    }
}
