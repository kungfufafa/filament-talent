<?php

namespace Database\Factories;

use App\Models\AttendanceSummary;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AttendanceSummary>
 */
class AttendanceSummaryFactory extends Factory
{
    protected $model = AttendanceSummary::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'employee_id' => Employee::factory(),
            'period' => fake()->unique()->bothify('???? ####'),
            'late_in_count' => fake()->numberBetween(0, 10),
            'leave_count' => fake()->numberBetween(0, 5),
            'sick_count' => fake()->numberBetween(0, 3),
            'notes' => null,
        ];
    }
}
