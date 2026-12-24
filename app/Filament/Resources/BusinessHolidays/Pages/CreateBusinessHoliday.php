<?php

namespace App\Filament\Resources\BusinessHolidays\Pages;

use App\Filament\Resources\BusinessHolidays\BusinessHolidayResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBusinessHoliday extends CreateRecord
{
    protected static string $resource = BusinessHolidayResource::class;
}
