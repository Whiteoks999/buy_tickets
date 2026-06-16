<?php

namespace App\Livewire;

use App\Models\Booking;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
class Profiles extends Component
{
    use WithPagination;
    public $user;

    public $orderDirection="asc";
    public $orderBy="trips.departure_time";

    public $period="2000-01-01 00:00:00";

    


    public function render(): mixed
    {
        //$this->period=date("2000-01-01 00:00:00");
        $bookings=Booking::query()
        ->where("user_id","=",Auth::id())
        ->where("status","=",1)
        ->where("booking_time", ">=",$this->period);

        $bookings = $bookings->with(['user', 'trip.route', 'seat', 'trip.bus', 'trip.price'])
        ->join('trips', 'bookings.trip_id', '=', 'trips.id')
        ->join('prices', 'prices.trip_id', '=', 'trips.id')
        ->orderBy($this->orderBy, $this->orderDirection)
        ->paginate(6);

        

        

        //dump($bookings);
        
        $this->user=User::find(Auth::id());
        return view('livewire.profiles',["user"=>$this->user,"bookings"=>$bookings])->layout('layouts.app');
    }

    
}
