<?php

namespace App\Filament\Resources\Reprimands\Pages;

use App\Filament\Resources\Reprimands\ReprimandResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewReprimand extends ViewRecord
{
    protected static string $resource = ReprimandResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
