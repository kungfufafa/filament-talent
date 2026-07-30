<?php

namespace App\Filament\Resources\SatelliteWebhooks\Pages;

use App\Filament\Resources\SatelliteWebhooks\SatelliteWebhookResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSatelliteWebhooks extends ListRecords
{
    protected static string $resource = SatelliteWebhookResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
