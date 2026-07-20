<?php

namespace App\Filament\Resources\Reprimands\Pages;

use App\Filament\Resources\Reprimands\ReprimandResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditReprimand extends EditRecord
{
    protected static string $resource = ReprimandResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
