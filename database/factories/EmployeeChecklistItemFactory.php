<?php

namespace Database\Factories;

use App\Models\EmployeeChecklist;
use App\Models\EmployeeChecklistItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EmployeeChecklistItem>
 */
class EmployeeChecklistItemFactory extends Factory
{
    protected $model = EmployeeChecklistItem::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'employee_checklist_id' => EmployeeChecklist::factory(),
            'label' => fake()->words(3, true),
            'section' => 'PERSONALIA',
            'sort_order' => 1,
            'is_done' => false,
            'completed_at' => null,
            'completed_by' => null,
        ];
    }
}
