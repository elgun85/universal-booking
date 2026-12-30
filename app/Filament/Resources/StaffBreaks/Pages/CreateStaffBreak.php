<?php

namespace App\Filament\Resources\StaffBreaks\Pages;

use App\Filament\Resources\StaffBreaks\StaffBreakResource;
use Filament\Resources\Pages\CreateRecord;

class CreateStaffBreak extends CreateRecord
{
    protected static string $resource = StaffBreakResource::class;
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
