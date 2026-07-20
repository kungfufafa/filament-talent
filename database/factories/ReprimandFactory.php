<?php

namespace Database\Factories;

use App\Enums\ReprimandType;
use App\Models\Employee;
use App\Models\Reprimand;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reprimand>
 */
class ReprimandFactory extends Factory
{
    protected $model = Reprimand::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'employee_id' => Employee::factory(),
            'company_id' => null,
            'type' => ReprimandType::Sp1,
            'start_date' => now()->toDateString(),
            'expired_date' => now()->addMonths(3)->toDateString(),
            'content' => fake()->sentence(),
            'feedback' => null,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (Reprimand $reprimand): void {
            if ($reprimand->company_id === null && $reprimand->employee_id !== null) {
                $employee = Employee::query()->find($reprimand->employee_id);
                $reprimand->company_id = $employee?->company_id;
            }
        })->afterCreating(function (Reprimand $reprimand): void {
            if ($reprimand->company_id === null) {
                $reprimand->update([
                    'company_id' => $reprimand->employee?->company_id,
                ]);
            }
        });
    }
}
