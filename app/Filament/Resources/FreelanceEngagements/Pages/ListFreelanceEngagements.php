<?php

namespace App\Filament\Resources\FreelanceEngagements\Pages;

use App\Filament\Resources\FreelanceEngagements\FreelanceEngagementResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFreelanceEngagements extends ListRecords
{
    protected static string $resource = FreelanceEngagementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
