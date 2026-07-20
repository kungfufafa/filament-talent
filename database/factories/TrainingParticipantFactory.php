<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\Training;
use App\Models\TrainingParticipant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TrainingParticipant>
 */
class TrainingParticipantFactory extends Factory
{
    protected $model = TrainingParticipant::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'training_id' => Training::factory(),
            'employee_id' => Employee::factory(),
            'participant_name' => null,
            'position' => fake()->jobTitle(),
            'score' => fake()->randomFloat(2, 5, 10),
        ];
    }
}
