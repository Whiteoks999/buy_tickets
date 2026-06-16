<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignIdFor(App\Models\User::class);
            $table->foreignIdFor(App\Models\Payment::class);
            $table->foreignIdFor(App\Models\Seat::class);
            $table->foreignIdFor(App\Models\Trip::class);
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(columns:'user_id');
            $table->dropColumn(columns:'payment_id');
            $table->dropColumn(columns:'seat_id');
            $table->dropColumn(columns:'trip_id');
            
        });
    }
};
