<?php

namespace Database\Factories;

use App\Models\Site;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Site>
 */
class SiteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->company().' Site',
            'location' => fake()->city(),
            'status' => 'active',
            'start_date' => fake()->date(),
            'total_budget' => fake()->numberBetween(100000, 2000000),
        ];
    }
}
