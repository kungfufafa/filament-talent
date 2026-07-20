<?php

namespace Database\Factories;

use App\Enums\ContractStatus;
use App\Models\Employee;
use App\Models\EmploymentContract;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EmploymentContract>
 */
class EmploymentContractFactory extends Factory
{
    protected $model = EmploymentContract::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'employee_id' => Employee::factory(),
            'period' => 'JANUARI',
            'contract_type' => 'PKWT',
            'start_date' => now()->subYear()->toDateString(),
            'end_date' => now()->addMonth()->toDateString(),
            'duration' => '1 tahun',
            'approval_user_id' => null,
            'status' => ContractStatus::Pending,
            'score' => null,
            'notes' => null,
        ];
    }
}
