<?php

namespace App\Filament\Resources\StaffTimeOffs\Pages;

use App\Filament\Resources\StaffTimeOffs\StaffTimeOffResource;
use Filament\Resources\Pages\CreateRecord;

class CreateStaffTimeOff extends CreateRecord
{
    protected static string $resource = StaffTimeOffResource::class;
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
