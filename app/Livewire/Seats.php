<?php

namespace App\Livewire;

use App\Models\Seat;
use Livewire\Component;
use Illuminate\Support\Facades\Schema;

class Seats extends Component
{
    public $orderDirection="asc";
    public $orderBy="id";
    public $perPage=5;
    public $search;

    public $field = [];

    public $trip_id,$number_seat,$is_available;

    public $seat;
    public $namebut="Сохранить";
    
    protected $rules =[
        "trip_id" =>'numeric',
        "number_seat"=>'numeric',
        "is_available"=>'bool'
    ];

    public function mount()
    {
        $this->field = $this->getField();
    }

    public function getField()
    {
        $columns = Schema::getColumnListing('seats'); // замените 'trips' на имя вашей таблицы
        $field = [];

        foreach ($columns as $column) {
            $type = Schema::getColumnType('seats', $column);
            $field[$column] = $type;
        }

        return $field;
    }

    public function render()
    {
        $search = '%' . $this->search . '%';
        $seats = Seat::withTrashed()
        ->where("trip_id", "like", $search)
        ->orderBY($this->orderBy, $this->orderDirection)->paginate($this->perPage);
        return view('livewire.seats', ['seats'=>$seats, 'field' => $this->field,'namebut'=>$this->namebut ])->layout('layouts.app');
    }

    public function delete($id){
        $seat = Seat::query()->find($id);
        $seat->delete();
    }

    public function restore($id){
        $seat = Seat::onlyTrashed()->find($id);
        $seat->restore();
    }

    public function store(){

        if($this->seat){
            $this->seat->update($this->validate());
            $this->seat=null;
        }else{
            //$this->namebut="Создать";
            Seat::create($this->validate());
        }
        
        $this->trip_id=null;
        $this->number_seat=null;
        $this->is_available=null;

    }

    public function update($id){
        
        $seat = Seat::query()->find($id);
        $this->seat=$seat;
        $this->trip_id=$seat->trip_id;
        $this->number_seat=$seat->number_seat;
        $this->is_available=$seat->departure_time;

    }

    public function cancel(){
        $this->seat=null;
        $this->trip_id=null;
        $this->number_seat=null;
        $this->is_available=null;
    }
}
