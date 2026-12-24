<?php

namespace App\Filament\Resources\StaffTimeOffs\Pages;

use App\Filament\Resources\StaffTimeOffs\StaffTimeOffResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStaffTimeOffs extends ListRecords
{
    protected static string $resource = StaffTimeOffResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
