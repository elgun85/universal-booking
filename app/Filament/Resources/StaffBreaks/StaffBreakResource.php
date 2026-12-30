<?php

namespace App\Filament\Resources\StaffBreaks;

use App\Filament\Resources\StaffBreaks\Pages\CreateStaffBreak;
use App\Filament\Resources\StaffBreaks\Pages\EditStaffBreak;
use App\Filament\Resources\StaffBreaks\Pages\ListStaffBreaks;
use App\Filament\Resources\StaffBreaks\Schemas\StaffBreakForm;
use App\Filament\Resources\StaffBreaks\Tables\StaffBreaksTable;
use App\Models\StaffBreaks;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class StaffBreakResource extends Resource
{
    protected static ?int $navigationSort = 2;

    public static function getNavigationGroup(): string
    {
        return __('resource.navigationGroup.team');
    }

    public  static function getNavigationLabel(): string
    {
        return __('resource.staffBreak.navigationLabel');
    }

    public  static function getModelLabel(): string
    {
        return __('resource.staffBreak.modelLabel');
    }

    public  static function getPluralModelLabel(): string
    {
        return __('resource.staffBreak.pluralModelLabel');
    }

    protected static ?string $model = StaffBreaks::class;


    public static function form(Schema $schema): Schema
    {
        return StaffBreakForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StaffBreaksTable::configure($table);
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
            'index' => ListStaffBreaks::route('/'),
            'create' => CreateStaffBreak::route('/create'),
            'edit' => EditStaffBreak::route('/{record}/edit'),
        ];
    }
}
