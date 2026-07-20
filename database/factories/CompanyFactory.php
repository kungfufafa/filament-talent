<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Group;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Company>
 */
class CompanyFactory extends Factory
{
    protected $model = Company::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'group_id' => Group::factory(),
            'name' => fake()->unique()->company(),
            'code' => fake()->unique()->lexify('CO???'),
            'is_active' => true,
        ];
    }
}
