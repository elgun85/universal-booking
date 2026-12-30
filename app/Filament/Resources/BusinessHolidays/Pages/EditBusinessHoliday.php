<?php

namespace App\Filament\Resources\BusinessHolidays\Pages;

use App\Filament\Resources\BusinessHolidays\BusinessHolidayResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBusinessHoliday extends EditRecord
{
    protected static string $resource = BusinessHolidayResource::class;
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
