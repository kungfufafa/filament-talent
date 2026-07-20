<?php

namespace Database\Factories;

use App\Models\Training;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Training>
 */
class TrainingFactory extends Factory
{
    protected $model = Training::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => 'Training '.fake()->unique()->words(3, true),
            'held_on' => fake()->date(),
            'category' => 'Onboarding',
            'notes' => null,
        ];
    }
}
