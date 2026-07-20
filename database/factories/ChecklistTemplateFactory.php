<?php

namespace Database\Factories;

use App\Enums\ChecklistType;
use App\Models\ChecklistTemplate;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ChecklistTemplate>
 */
class ChecklistTemplateFactory extends Factory
{
    protected $model = ChecklistTemplate::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Default '.fake()->unique()->word().' checklist',
            'type' => ChecklistType::In,
            'company_id' => null,
            'is_active' => true,
        ];
    }

    public function out(): static
    {
        return $this->state(fn (): array => [
            'type' => ChecklistType::Out,
            'name' => 'Default OUT checklist',
        ]);
    }
}
