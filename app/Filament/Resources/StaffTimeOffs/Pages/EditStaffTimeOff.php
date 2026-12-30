<?php

namespace App\Filament\Resources\StaffTimeOffs\Pages;

use App\Filament\Resources\StaffTimeOffs\StaffTimeOffResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditStaffTimeOff extends EditRecord
{
    protected static string $resource = StaffTimeOffResource::class;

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
