<?php

namespace Database\Factories;

use App\Enums\ChecklistType;
use App\Models\ChecklistTemplate;
use App\Models\Employee;
use App\Models\EmployeeChecklist;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EmployeeChecklist>
 */
class EmployeeChecklistFactory extends Factory
{
    protected $model = EmployeeChecklist::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'employee_id' => Employee::factory(),
            'checklist_template_id' => ChecklistTemplate::factory(),
            'type' => ChecklistType::In,
            'event_date' => fake()->date(),
            'resign_status' => null,
        ];
    }
}
