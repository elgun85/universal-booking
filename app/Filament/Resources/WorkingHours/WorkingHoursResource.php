<?php

namespace App\Filament\Resources\WorkingHours;

use App\Filament\Resources\WorkingHours\Pages\CreateWorkingHours;
use App\Filament\Resources\WorkingHours\Pages\EditWorkingHours;
use App\Filament\Resources\WorkingHours\Pages\ListWorkingHours;
use App\Filament\Resources\WorkingHours\Schemas\WorkingHoursForm;
use App\Filament\Resources\WorkingHours\Tables\WorkingHoursTable;
use App\Models\WorkingHour;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class WorkingHoursResource extends Resource
{
    protected static ?int $navigationSort = 4;

    public static function getNavigationGroup(): string
    {
        return __('resource.navigationGroup.team');
    }

    public  static function getNavigationLabel(): string
    {
        return __('resource.workingHours.navigationLabel');
    }

    public  static function getModelLabel(): string
    {
        return __('resource.workingHours.modelLabel');
    }

    public  static function getPluralModelLabel(): string
    {
        return __('resource.workingHours.pluralModelLabel');
    }



    protected static ?string $model = WorkingHour::class;


    public static function form(Schema $schema): Schema
    {
        return WorkingHoursForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WorkingHoursTable::configure($table);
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
            'index' => ListWorkingHours::route('/'),
            'create' => CreateWorkingHours::route('/create'),
            'edit' => EditWorkingHours::route('/{record}/edit'),
        ];
    }
}
