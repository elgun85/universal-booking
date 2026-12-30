<?php

namespace App\Filament\Resources\StaffBreaks\Pages;

use App\Filament\Resources\StaffBreaks\StaffBreakResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditStaffBreak extends EditRecord
{
    protected static string $resource = StaffBreakResource::class;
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
