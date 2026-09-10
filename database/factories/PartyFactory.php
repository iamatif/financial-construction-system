<?php

namespace Database\Factories;

use App\Models\Party;
use Illuminate\Database\Eloquent\Factories\Factory;

class PartyFactory extends Factory
{
    protected $model = \App\Models\Party::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->company,
            'type' => $this->faker->randomElement(['contractor', 'vendor', 'employee']),
            'phone' => $this->faker->unique()->numerify('03##########'),
            'cnic' => $this->faker->unique()->numerify('#####-#######-#'),
            'address' => $this->faker->streetAddress . ', ' . $this->faker->city,
        ];
    }
}
