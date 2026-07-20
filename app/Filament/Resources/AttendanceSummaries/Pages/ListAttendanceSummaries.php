<?php

namespace App\Filament\Resources\AttendanceSummaries\Pages;

use App\Filament\Resources\AttendanceSummaries\AttendanceSummaryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAttendanceSummaries extends ListRecords
{
    protected static string $resource = AttendanceSummaryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
