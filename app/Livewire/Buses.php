<?php

namespace App\Livewire;

use App\Models\Bus;
use Livewire\Component;
use Illuminate\Support\Facades\Schema;

class Buses extends Component
{
    public $orderDirection="asc";
    public $orderBy="id";
    public $perPage=5;

    public $search;

    public $field = [];

    public $bus_number,$capacity;

    public $bus;
    public $namebut="Сохранить";
    
    protected $rules =[
        "bus_number" =>'numeric',
        "capacity"=>'',
    ];

    public function mount()
    {
        $this->field = $this->getField();
    }

    public function getField()
    {
        $columns = Schema::getColumnListing('buses'); // замените 'trips' на имя вашей таблицы
        $field = [];

        foreach ($columns as $column) {
            $type = Schema::getColumnType('buses', $column);
            $field[$column] = $type;
        }

        return $field;
    }


    public function render()
    {
        $search = '%' . $this->search . '%';
        $buses = Bus::withTrashed()
        ->where("capacity", "like", $search)
        ->orderBY($this->orderBy, $this->orderDirection)->paginate($this->perPage);
        return view('livewire.buses', ['buses'=>$buses, 'field' => $this->field,'namebut'=>$this->namebut ])->layout('layouts.app');
    }

    public function delete($id){
        $bus = Bus::query()->find($id);
        $bus->delete();
    }

    public function restore($id){
        $bus = Bus::onlyTrashed()->find($id);
        $bus->restore();
    }

    public function store(){

        if($this->bus){
            $this->bus->update($this->validate());
            $this->bus=null;
        }else{
            //$this->namebut="Создать";
            Bus::create($this->validate());
        }
        
        $this->bus_number=null;
        $this->capacity=null;

    }

    public function update($id){
        
        $bus = Bus::query()->find($id);
        $this->bus=$bus;
        $this->bus_number=$bus->bus_number;
        $this->capacity=$bus->capacity;

    }


    public function cancel(){
        $this->bus=null;
        $this->bus_number=null;
        $this->capacity=null;
    }
}
