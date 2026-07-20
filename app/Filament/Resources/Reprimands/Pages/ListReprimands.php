<?php

namespace App\Filament\Resources\Reprimands\Pages;

use App\Filament\Resources\Reprimands\ReprimandResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListReprimands extends ListRecords
{
    protected static string $resource = ReprimandResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
