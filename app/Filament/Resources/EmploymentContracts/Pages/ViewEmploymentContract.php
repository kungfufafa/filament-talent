<?php

namespace App\Filament\Resources\EmploymentContracts\Pages;

use App\Filament\Resources\EmploymentContracts\EmploymentContractResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewEmploymentContract extends ViewRecord
{
    protected static string $resource = EmploymentContractResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
