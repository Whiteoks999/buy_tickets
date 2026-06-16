<?php

namespace App\Livewire;

use App\Models\Trip;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Schema;
class Tripes extends Component
{
    use WithPagination;

    public $orderDirection="asc";
    public $orderBy="id";
    public $perPage=5;

    public $search;
    

    public $field = [];

    public $bus_id,$rout_id,$departure_time,$arrival_time;

    public $trip;
    public $namebut="Сохранить";
    
    protected $rules =[
        "bus_id" =>'numeric',
        "route_id"=>'numeric',
        "departure_time"=>'date',
        "arrival_time"=>'date',
    ];

    public function mount()
    {
        $this->field = $this->getField();
    }

    public function getField()
    {
        $columns = Schema::getColumnListing('trips'); // замените 'trips' на имя вашей таблицы
        $field = [];

        foreach ($columns as $column) {
            $type = Schema::getColumnType('trips', $column);
            $field[$column] = $type;
        }

        return $field;
    }



    public function render()
    {
       // dd((new Trip())->getFillable());

        $search = '%' . $this->search . '%';
        $tripes = Trip::withTrashed()
        ->where("route_id", "like", $search)
        ->orderBY($this->orderBy, $this->orderDirection)
        ->paginate($this->perPage);
        return view('livewire.tripes',['tripes'=>$tripes, 'field' => $this->field,'namebut'=>$this->namebut ])->layout('layouts.app');
    }

    public function delete($id){
        $trip = Trip::query()->find($id);
        $trip->delete();
    }

    
    public function restore($id){
        $trip = Trip::onlyTrashed()->find($id);
        $trip->restore();
    }

    public function store(){

        if($this->trip){
            $this->trip->update($this->validate());
            $this->trip=null;
        }else{
            //$this->namebut="Создать";
            Trip::create($this->validate());
        }
        
        $this->bus_id=null;
        $this->route_id=null;
        $this->departure_time=null;
        $this->arrival_time=null;
    }

    public function update($id){
        
        $trip = Trip::query()->find($id);
        $this->trip=$trip;
        $this->bus_id=$trip->bus_id;
        $this->route_id=$trip->route_id;
        $this->departure_time=$trip->departure_time;
        $this->arrival_time=$trip->arrival_time;
    }

    public function cancel(){
        $this->trip=null;
        $this->bus_id=null;
        $this->route_id=null;
        $this->departure_time=null;
        $this->arrival_time=null;

    }
}

