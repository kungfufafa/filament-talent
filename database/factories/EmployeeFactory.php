<?php

namespace Database\Factories;

use App\Enums\EmployeeStatus;
use App\Enums\Gender;
use App\Models\Company;
use App\Models\Employee;
use App\Models\JobLevel;
use App\Models\JobPosition;
use App\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'employee_code' => fake()->unique()->numerify('20##.##.##.##'),
            'external_talenta_id' => (string) fake()->unique()->numberBetween(1000000, 9999999),
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'mobile_phone' => fake()->phoneNumber(),
            'phone' => null,
            'gender' => fake()->randomElement(Gender::cases()),
            'birth_date' => fake()->date(),
            'marital_status' => fake()->randomElement(['Single', 'Married']),
            'company_id' => Company::factory(),
            'organization_id' => null,
            'job_position_id' => null,
            'job_level_id' => JobLevel::factory(),
            'branch_name' => fake()->company(),
            'join_date' => fake()->date(),
            'status' => EmployeeStatus::Active,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (Employee $employee): void {
            if ($employee->company_id === null) {
                return;
            }

            if ($employee->organization_id === null) {
                $employee->organization_id = Organization::factory()->create([
                    'company_id' => $employee->company_id,
                ])->id;
            }

            if ($employee->job_position_id === null) {
                $employee->job_position_id = JobPosition::factory()->create([
                    'company_id' => $employee->company_id,
                ])->id;
            }
        })->afterCreating(function (Employee $employee): void {
            $updates = [];

            if ($employee->organization_id === null) {
                $updates['organization_id'] = Organization::factory()->create([
                    'company_id' => $employee->company_id,
                ])->id;
            }

            if ($employee->job_position_id === null) {
                $updates['job_position_id'] = JobPosition::factory()->create([
                    'company_id' => $employee->company_id,
                ])->id;
            }

            if ($updates !== []) {
                $employee->update($updates);
            }
        });
    }

    public function resigned(): static
    {
        return $this->state(fn (): array => [
            'status' => EmployeeStatus::Resigned,
        ]);
    }
}
