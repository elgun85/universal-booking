<?php

namespace App\Filament\Resources\StaffTimeOffs;

use App\Filament\Resources\StaffTimeOffs\Pages\CreateStaffTimeOff;
use App\Filament\Resources\StaffTimeOffs\Pages\EditStaffTimeOff;
use App\Filament\Resources\StaffTimeOffs\Pages\ListStaffTimeOffs;
use App\Filament\Resources\StaffTimeOffs\Schemas\StaffTimeOffForm;
use App\Filament\Resources\StaffTimeOffs\Tables\StaffTimeOffsTable;
use App\Models\StaffTimeOff;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class StaffTimeOffResource extends Resource
{
    protected static ?int $navigationSort = 3;

    public static function getNavigationGroup(): string
    {
        return __('resource.navigationGroup.team');
    }

    public  static function getNavigationLabel(): string
    {
        return __('resource.staffTimeOff.navigationLabel');
    }

    public  static function getModelLabel(): string
    {
        return __('resource.staffTimeOff.modelLabel');
    }

    public  static function getPluralModelLabel(): string
    {
        return __('resource.staffTimeOff.pluralModelLabel');
    }

    protected static ?string $model = StaffTimeOff::class;


    public static function form(Schema $schema): Schema
    {
        return StaffTimeOffForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StaffTimeOffsTable::configure($table);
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
            'index' => ListStaffTimeOffs::route('/'),
            'create' => CreateStaffTimeOff::route('/create'),
            'edit' => EditStaffTimeOff::route('/{record}/edit'),
        ];
    }
}
