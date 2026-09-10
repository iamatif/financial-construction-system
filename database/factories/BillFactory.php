<?php

namespace Database\Factories;

use App\Models\bill;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<bill>
 */
class BillFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'party_id' => \App\Models\Party::factory(),
            'bill_no' => 'BILL-'.fake()->unique()->numerify('####'),
            'total_amount' => fake()->numberBetween(5000, 500000),
            'bill_date' => fake()->date(),
        ];
    }
}
