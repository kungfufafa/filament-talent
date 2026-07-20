<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\FreelanceEngagement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FreelanceEngagement>
 */
class FreelanceEngagementFactory extends Factory
{
    protected $model = FreelanceEngagement::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'company_id' => Company::factory(),
            'placement' => fake()->city(),
            'engagement_type' => fake()->randomElement(['freelance', 'part_time']),
            'contract_start' => now()->toDateString(),
            'contract_end' => now()->addMonths(3)->toDateString(),
            'esign_sent' => false,
            'stamp_duty_cost' => 10100,
            'notes' => null,
        ];
    }
}
