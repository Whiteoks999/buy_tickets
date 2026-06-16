<?php

namespace App\Livewire;

use App\Models\Booking;
use App\Models\Price;
use App\Models\Route;
use App\Models\User;
use Livewire\Component;
use App\Models\Trip;
use App\Models\Seat;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;

class Indexs extends Component
{
   use WithPagination;

public $search_1;
public $search_2;

public $date;

public $city_1='';

public $city_2='';


public $prices=[];

public $orderBy='departure_time';

public $price_min=0;
public $price_max=1000;

public $bus;
public $selectedSeatId = [];

public $nameclass="seat";

public $id=null;

public $trip_id;

public $count;

public $user;

public $orderDirection="asc";


    public function render()
    {
        $this->user=User::find(Auth::id());

        $tripes=[];

        if ($this->search_1 !== null && $this->search_2 !== null) {
            $search_1 = '%' . $this->search_1 . '%';
            $search_2 = '%' . $this->search_2 . '%';

            // Получаем маршрут по условиям поиска
            $route = Route::where("departure_city", "like", $search_1)
                          ->where("arrival_city", "like", $search_2)
                          ->first();

            // Если маршрут найден, получаем соответствующие поездки
            if ($route) {
                $this->city_1=$route->departure_city;
                $this->city_2=$route->arrival_city;
                if ($this->date) {
   
                    $tripes = Trip::join("prices","trips.id","=","prices.trip_id")
                    //->join("buses", 'trips.bus_id',"=","buses.id")
                    ->where("route_id", $route->id)->where("amount","<=",$this->price_max)
                    ->where("amount",">",$this->price_min)
                    
                                        ->whereDate('departure_time', $this->date)->orderBy($this->orderBy,$this->orderDirection)
                                        ->get();
                                        
                } else {

                    $tripes = Trip::join("prices","trips.id","=","prices.trip_id")
                    
                    ->where("route_id",$route->id)->where("amount","<=",$this->price_max)
                    ->where("amount",">",$this->price_min)
                    ->orderBy($this->orderBy,$this->orderDirection)->get();
                   // dd($tripes);
                }

            }
        }

        //dump($tripes);
    


        return view('livewire.indexs',['seat'=>$this->nameclass,'selectedSeatId'=>$this->selectedSeatId, 'bus'=>$this->bus,'tripes'=>$tripes,'city_1'=>$this->city_1, 'city_2'=>$this->city_2])->layout('layouts.app');
    }


    public function book($id){
        //dd($this->tripes);
        if($id){
            $this->bus = Seat::where("trip_id",$id)->get();
            $this->trip_id=0;
            $this->trip_id=$id;
        }
        
    }


    public function setActive_($id){

            $this->id=$id;
            $seat=Seat::query()->find($id);
            if(!in_array($this->id,$this->selectedSeatId)&&$seat->is_available===1){
               array_push($this->selectedSeatId,$this->id);     
               
            }
       
        //if($seat->is_available){
            //$seat->is_available = 0;

       // }else{
            //$seat->is_available = 1;
 
      //  }   
    }

    public function setActiveOff(){
            $this->selectedSeatId = [];
    }


    public function block(){
        $this->count++;
        if($this->count>1){
            if(!empty($this->selectedSeatId)){
                foreach($this->selectedSeatId as $id){
                    $seat=Seat::query()->find($id);
                    $seat->update(['is_available' => 0]);
                    Booking::create(["booking_time"=>date('Y-m-d H:i:s',strtotime("+4 hours")),"user_id"=>Auth::id(),
                "seat_id"=>$id, "trip_id"=>$this->trip_id]);
                }
                return redirect()->to('/pays');
            }
        }

    }

    public function exit(){
        $this->bus=null;
    }



}
