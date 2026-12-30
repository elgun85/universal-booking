<?php

namespace App\Filament\Resources\CustomerNotes;

use App\Filament\Resources\CustomerNotes\Pages\CreateCustomerNote;
use App\Filament\Resources\CustomerNotes\Pages\EditCustomerNote;
use App\Filament\Resources\CustomerNotes\Pages\ListCustomerNotes;
use App\Filament\Resources\CustomerNotes\Schemas\CustomerNoteForm;
use App\Filament\Resources\CustomerNotes\Tables\CustomerNotesTable;
use App\Models\CustomerNote;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class CustomerNoteResource extends Resource
{
    protected static ?int $navigationSort = 2;

    public static function getNavigationGroup(): string
    {
        return __('resource.navigationGroup.customer');
    }

    public  static function getNavigationLabel(): string
    {
        return __('resource.customerNote.navigationLabel');
    }

    public  static function getModelLabel(): string
    {
        return __('resource.customerNote.modelLabel');
    }

    public  static function getPluralModelLabel(): string
    {
        return __('resource.customerNote.pluralModelLabel');
    }

    protected static ?string $model = CustomerNote::class;


    public static function form(Schema $schema): Schema
    {
        return CustomerNoteForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CustomerNotesTable::configure($table);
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
            'index' => ListCustomerNotes::route('/'),
            'create' => CreateCustomerNote::route('/create'),
            'edit' => EditCustomerNote::route('/{record}/edit'),
        ];
    }
}
