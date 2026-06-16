<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment_card>
 */
class Payment_cardFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => fake()->biasedNumberBetween(1,1),
            'number' => fake()->randomNumber(),
            'expiration_date' => fake()->dateTimeThisYear(),
            'cvv' => fake()->regexify('[0-9]{3}') ,
            'status' => fake()->regexify('[A-Za-z]{5}') 
        ];
    }
}
