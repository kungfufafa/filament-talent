<?php

namespace App\Filament\Resources\FreelanceEngagements\Pages;

use App\Filament\Resources\FreelanceEngagements\FreelanceEngagementResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditFreelanceEngagement extends EditRecord
{
    protected static string $resource = FreelanceEngagementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
