<?php

namespace Database\Factories;

use App\Models\BankAccount;
use Illuminate\Database\Eloquent\Factories\Factory;

class BankAccountFactory extends Factory
{
    protected $model = \App\Models\BankAccount::class;

    public function definition(): array
    {
        return [         
            'account_name' => $this->faker->company . ' Bank',  
            'account_no' => $this->faker->bankAccountNumber,  
            'current_balance' => $this->faker->randomFloat(2, 50000, 500000), 
            'type' => $this->faker->randomElement(['bank', 'cash']),  

        ];
    }
}
