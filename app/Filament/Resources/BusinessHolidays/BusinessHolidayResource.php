<?php

namespace App\Filament\Resources\BusinessHolidays;

use App\Filament\Resources\BusinessHolidays\Pages\CreateBusinessHoliday;
use App\Filament\Resources\BusinessHolidays\Pages\EditBusinessHoliday;
use App\Filament\Resources\BusinessHolidays\Pages\ListBusinessHolidays;
use App\Filament\Resources\BusinessHolidays\Schemas\BusinessHolidayForm;
use App\Filament\Resources\BusinessHolidays\Tables\BusinessHolidaysTable;
use App\Models\BusinessHoliday;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class BusinessHolidayResource extends Resource
{
    protected static ?int $navigationSort = 5;


    public static function getNavigationGroup(): string
    {
        return __('resource.navigationGroup.team');
    }

    public  static function getNavigationLabel(): string
    {
        return __('resource.businessHoliday.navigationLabel');
    }

    public  static function getModelLabel(): string
    {
        return __('resource.businessHoliday.modelLabel');
    }

    public  static function getPluralModelLabel(): string
    {
        return __('resource.businessHoliday.pluralModelLabel');
    }

    protected static ?string $model = BusinessHoliday::class;


    public static function form(Schema $schema): Schema
    {
        return BusinessHolidayForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BusinessHolidaysTable::configure($table);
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
            'index' => ListBusinessHolidays::route('/'),
            'create' => CreateBusinessHoliday::route('/create'),
            'edit' => EditBusinessHoliday::route('/{record}/edit'),
        ];
    }
}
