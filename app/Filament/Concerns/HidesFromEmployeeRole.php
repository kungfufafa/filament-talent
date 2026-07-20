<?php

namespace App\Filament\Concerns;

use App\Enums\UserRole;

trait HidesFromEmployeeRole
{
    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->role !== UserRole::Employee;
    }
}
