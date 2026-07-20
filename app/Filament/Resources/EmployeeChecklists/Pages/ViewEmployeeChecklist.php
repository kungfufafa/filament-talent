<?php

namespace App\Filament\Resources\EmployeeChecklists\Pages;

use App\Filament\Resources\EmployeeChecklists\EmployeeChecklistResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewEmployeeChecklist extends ViewRecord
{
    protected static string $resource = EmployeeChecklistResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
