<?php

namespace App\Filament\Resources\BusinessHolidays\Pages;

use App\Filament\Resources\BusinessHolidays\BusinessHolidayResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBusinessHolidays extends ListRecords
{
    protected static string $resource = BusinessHolidayResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
