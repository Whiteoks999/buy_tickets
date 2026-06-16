<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        \App\Models\Route::factory(20)->create();
        \App\Models\Schedule::factory(20)->create();
        \App\Models\Price::factory(20)->create();
        \App\Models\Bus::factory(20)->create();
        \App\Models\Trip::factory(20)->create();
        \App\Models\Seat::factory(100)->create();
        \App\Models\Booking::factory(30)->create();
        \App\Models\Ticket::factory(30)->create();
        \App\Models\Payment::factory(30)->create();
        \App\Models\Payment_card::factory(1)->create();
        \App\Models\User::factory(20)->create();
    }
}
