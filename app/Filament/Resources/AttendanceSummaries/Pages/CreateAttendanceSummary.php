<?php

namespace App\Filament\Resources\AttendanceSummaries\Pages;

use App\Filament\Resources\AttendanceSummaries\AttendanceSummaryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAttendanceSummary extends CreateRecord
{
    protected static string $resource = AttendanceSummaryResource::class;
}
