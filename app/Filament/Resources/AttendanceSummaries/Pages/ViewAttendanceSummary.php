<?php

namespace App\Filament\Resources\AttendanceSummaries\Pages;

use App\Filament\Resources\AttendanceSummaries\AttendanceSummaryResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAttendanceSummary extends ViewRecord
{
    protected static string $resource = AttendanceSummaryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
