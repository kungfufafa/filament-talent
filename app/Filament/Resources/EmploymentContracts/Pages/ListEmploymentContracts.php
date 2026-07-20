<?php

namespace App\Filament\Resources\EmploymentContracts\Pages;

use App\Filament\Resources\EmploymentContracts\EmploymentContractResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEmploymentContracts extends ListRecords
{
    protected static string $resource = EmploymentContractResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
