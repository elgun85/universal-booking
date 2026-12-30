<?php

namespace App\Filament\Resources\Staff\RelationManagers;

use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Unique;

class WorkingHoursRelationManager extends RelationManager
{
    protected static string $relationship = 'workingHours';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('day_of_week')
                    ->label(__('resource.day_of_week'))

                    ->options([
                        1 => 'Mon',
                        2 => 'Tue',
                        3 => 'Wed',
                        4 => 'Thu',
                        5 => 'Fri',
                        6 => 'Sat',
                        7 => 'Sun',
                    ])
                    ->unique(ignoreRecord: true, modifyRuleUsing: fn(Unique $rule) => $rule->where('staff_id', $this->getOwnerRecord()->getKey())),

                Toggle::make('is_day_off')->label(__('resource.is_day_off'))->live(),
                TimePicker::make('start_time')->label(__('resource.start_time'))->seconds(false)->required(fn($get) => ! $get('is_day_off')),
                TimePicker::make('end_time')->label(__('resource.end_time'))->seconds(false)->required(fn($get) => ! $get('is_day_off')),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('day_of_week')
            ->columns([
                TextColumn::make('day_of_week')
                    ->label(__('resource.day_of_week'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('start_time')
                    ->label(__('resource.start_time'))
                    ->time()
                    ->sortable(),
                TextColumn::make('end_time')
                    ->label(__('resource.end_time'))
                    ->time()
                    ->sortable(),
                ToggleColumn::make('is_day_off')
                    ->label(__('resource.is_day_off')),

            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(),
                AssociateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DissociateAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DissociateBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
