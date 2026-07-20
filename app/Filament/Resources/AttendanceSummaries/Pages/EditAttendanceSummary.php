<?php

namespace App\Filament\Resources\AttendanceSummaries\Pages;

use App\Filament\Resources\AttendanceSummaries\AttendanceSummaryResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAttendanceSummary extends EditRecord
{
    protected static string $resource = AttendanceSummaryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
