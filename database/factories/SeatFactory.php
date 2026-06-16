<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Seat>
 */
class SeatFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'trip_id' => fake()->biasedNumberBetween(1,20),
            'number_seat' => fake()->biasedNumberBetween(1,35),
            'is_available' => fake()->boolean(),
        ];
    }
}
