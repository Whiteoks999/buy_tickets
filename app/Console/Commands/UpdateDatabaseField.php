<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Models\Seat;
use Illuminate\Console\Command;
use Log;

class UpdateDatabaseField extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-database-field';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $arrBooking=Booking::query()->get();

        foreach($arrBooking as $booking){
            

            $originalTime = strtotime($booking->booking_time);
            $newTime = strtotime("+5 minutes", $originalTime);
            $date = date("Y-m-d H:i:s", $newTime);
            $d=date("Y-m-d H:i:s",strtotime("+4 hours"));
            Log::info("local date: {$d}");
            Log::info("booling date: {$date}");
            $f=$d>$date;

            Log::info("booling date: " . ($f ? 'true' : 'false'));

            if((date("Y-m-d H:i:s",strtotime("+4 hours"))>$date) && ($booking->status===NULL)){
                $booking->update(["status"=>false]);
                Log::info("update");
                $seat = Seat::query()->where("id","=",$booking->seat_id)->orderBY('updated_at', 'desc')->first();
                if($seat){
                    $seat->update(["is_available"=>true]);
                }
                
            }
        }
    }
}
