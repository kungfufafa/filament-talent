<?php

namespace App\Filament\Resources\EmployeeChecklists\Pages;

use App\Filament\Resources\EmployeeChecklists\EmployeeChecklistResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEmployeeChecklists extends ListRecords
{
    protected static string $resource = EmployeeChecklistResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
