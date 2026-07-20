<?php

namespace App\Filament\Resources\EmployeeChecklists\Pages;

use App\Filament\Resources\EmployeeChecklists\EmployeeChecklistResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditEmployeeChecklist extends EditRecord
{
    protected static string $resource = EmployeeChecklistResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
