<?php

namespace App\Filament\Resources\StaffBreaks\Pages;

use App\Filament\Resources\StaffBreaks\StaffBreakResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStaffBreaks extends ListRecords
{
    protected static string $resource = StaffBreakResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
