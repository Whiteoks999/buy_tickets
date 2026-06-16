<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'payment_card_id' => fake()->biasedNumberBetween(1,30),
            'amount' => fake()->randomDigit(),
            'payment_time' => fake()->dateTime(),
            'payment_status' => fake()->regexify('[A-Za-z]{15}') ,
        ];
    }
}
