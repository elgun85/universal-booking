<?php

namespace App\Filament\Resources\Staff\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TimeOffsRelationManager extends RelationManager
{
    protected static string $relationship = 'timeOffs';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                DateTimePicker::make('start_at')
                    ->label(__('resource.start_at')),
                DateTimePicker::make('end_at')
                    ->label(__('resource.end_at')),
                TextInput::make('reason')
                    ->label(__('resource.reason')),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('start_at')
            ->columns([
                TextColumn::make('start_at')
                    ->label(__('resource.start_at'))
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('end_at')
                    ->label(__('resource.end_at'))
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('reason')
                    ->label(__('resource.reason'))
                    ->searchable(),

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
