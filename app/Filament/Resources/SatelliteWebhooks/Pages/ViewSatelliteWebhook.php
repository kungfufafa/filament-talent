<?php

namespace App\Filament\Resources\SatelliteWebhooks\Pages;

use App\Filament\Resources\SatelliteWebhooks\SatelliteWebhookResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSatelliteWebhook extends ViewRecord
{
    protected static string $resource = SatelliteWebhookResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
