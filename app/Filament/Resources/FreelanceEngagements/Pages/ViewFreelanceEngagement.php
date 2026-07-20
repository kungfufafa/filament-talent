<?php

namespace App\Filament\Resources\FreelanceEngagements\Pages;

use App\Filament\Resources\FreelanceEngagements\FreelanceEngagementResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewFreelanceEngagement extends ViewRecord
{
    protected static string $resource = FreelanceEngagementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
