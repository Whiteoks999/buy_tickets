<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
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
            'payment_id' => fake()->biasedNumberBetween(1,50),
            'seat_id' => fake()->biasedNumberBetween(1,50),
            'trip_id' => fake()->biasedNumberBetween(1,40),
            'booking_time' => fake()->dateTime(),
        ];
    }
}
