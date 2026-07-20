<?php

namespace App\Filament\Widgets;

use App\Enums\EmployeeStatus;
use App\Enums\UserRole;
use App\Models\Company;
use App\Models\Employee;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class HeadcountByCompanyWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()?->role !== UserRole::Employee;
    }

    protected function getStats(): array
    {
        $totalActive = Employee::query()
            ->where('status', EmployeeStatus::Active)
            ->count();

        $companyCount = Company::query()->where('is_active', true)->count();

        $topCompany = Company::query()
            ->withCount(['employees as active_employees_count' => fn ($query) => $query->where('status', EmployeeStatus::Active)])
            ->orderByDesc('active_employees_count')
            ->first();

        return [
            Stat::make('Active employees', (string) $totalActive)
                ->description('All companies')
                ->color('success'),
            Stat::make('Active companies', (string) $companyCount)
                ->description('Badan usaha')
                ->color('primary'),
            Stat::make(
                'Largest company',
                $topCompany?->name ?? '—',
            )
                ->description($topCompany ? "{$topCompany->active_employees_count} active" : 'No data')
                ->color('warning'),
        ];
    }
}
