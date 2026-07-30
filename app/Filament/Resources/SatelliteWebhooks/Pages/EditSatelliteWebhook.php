<?php

namespace App\Filament\Resources\SatelliteWebhooks\Pages;

use App\Filament\Resources\SatelliteWebhooks\SatelliteWebhookResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditSatelliteWebhook extends EditRecord
{
    protected static string $resource = SatelliteWebhookResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
