<?php

namespace App\Livewire;

use App\Models\Booking;
use Livewire\Component;
use Illuminate\Support\Facades\Schema;

class Bookings extends Component
{
    public $orderDirection="asc";
    public $orderBy="id";
    public $perPage=5;
    public $search;

    public $field = [];

    public $user_id,$payment_id,$seat_id,$trip_id,$booking_time,$status;

    public $booking;
    public $namebut="Сохранить";
    
    protected $rules =[
        "user_id" =>'numeric',
        "payment_id"=>'numeric',
        "seat_id"=>'numeric',
        "trip_id"=>'numeric',
"booking_time"=>'date',
"status"=>"boolean"
    ];

    public function mount()
    {
        $this->field = $this->getField();
    }

    public function getField()
    {
        $columns = Schema::getColumnListing('bookings'); // замените 'trips' на имя вашей таблицы
        $field = [];

        foreach ($columns as $column) {
            $type = Schema::getColumnType('bookings', $column);
            $field[$column] = $type;
        }

        return $field;
    }

    public function render()
    {
        $search = '%' . $this->search . '%';
        $bookings = Booking::withTrashed()
        ->where("user_id", "like", $search)
        ->orderBY($this->orderBy, $this->orderDirection)->paginate($this->perPage);
        return view('livewire.bookings', ['bookings'=>$bookings, 'field' => $this->field,'namebut'=>$this->namebut ])->layout('layouts.app');
    }

    public function delete($id){
        $booking = Booking::query()->find($id);
        $booking->delete();
    }

    public function restore($id){
        $booking = Booking::onlyTrashed()->find($id);
        $booking->restore();
    }

    public function store(){

        if($this->booking){
            $this->booking->update($this->validate());
            $this->booking=null;
        }else{
            //$this->namebut="Создать";
            Booking::create($this->validate());
        }
        $this->user_id=null;
        $this->payment_id=null;
        $this->seat_id=null;
        $this->trip_id=null;
        $this->booking_time=null;
        $this->status=null;
    }

    public function update($id){
        
        $booking = Booking::query()->find($id);
        $this->booking=$booking;
        $this->user_id=$booking->user_id;
        $this->payment_id=$booking->payment_id;
        $this->seat_id=$booking->seat_id;
        $this->trip_id=$booking->trip_id;
        $this->booking_time=$booking->booking_time;
        $this->status=$booking->status;
    }

    public function cancel(){
        $this->booking=null;
        $this->user_id=null;
        $this->payment_id=null;
        $this->seat_id=null;
        $this->trip_id=null;
        $this->booking_time=null;
        $this->status=null;
    }
}
