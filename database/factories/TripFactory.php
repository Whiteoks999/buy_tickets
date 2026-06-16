<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Trip>
 */
class TripFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'bus_id' => fake()->biasedNumberBetween(1,20),
            'rout_id' => fake()->biasedNumberBetween(1,50),
            'departure_time' => fake()->dateTime(),
            'arrival_time' => fake()->dateTime(),
        ];
    }
}
