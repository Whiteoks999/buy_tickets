<?php

namespace App\Livewire;

use App\Models\Schedule;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class Schedules extends Component
{
    public $orderDirection="asc";
    public $orderBy="id";
    public $perPage=5;
    public $search;
    public $field = [];

    public $route_id,$day_of_week,$departure_time,$arrival_time;

    public $schedul;
    public $namebut="Сохранить";
    
    protected $rules =[
        "route_id" =>'numeric',
        "day_of_week"=>'',
        "departure_time"=>'date',
        "arrival_time"=>'date',
    ];

    public function mount()
    {
        $this->field = $this->getField();
    }

    public function getField()
    {
        $columns = Schema::getColumnListing('schedules'); // замените 'trips' на имя вашей таблицы
        $field = [];

        foreach ($columns as $column) {
            $type = Schema::getColumnType('schedules', $column);
            $field[$column] = $type;
        }

        return $field;
    }

    public function render()
    {
        $search = '%' . $this->search . '%';
        $schedules = Schedule::withTrashed()
        ->where("day_of_week", "like", $search)
        ->orderBY($this->orderBy, $this->orderDirection)->paginate($this->perPage);
        return view('livewire.schedules', ['schedules'=>$schedules, 'field' => $this->field,'namebut'=>$this->namebut ])->layout('layouts.app');
    }

    public function delete($id){
        $schedule = Schedule::query()->find($id);
        $schedule->delete();
    }

    public function restore($id){
        $schedule = Schedule::onlyTrashed()->find($id);
        $schedule->restore();
    }

    public function store(){

        if($this->schedul){
            $this->schedul->update($this->validate());
            $this->schedul=null;
        }else{
            //$this->namebut="Создать";
            Schedule::create($this->validate());
        }
        
        $this->route_id=null;
        $this->day_of_week=null;
        $this->departure_time=null;
        $this->arrival_time=null;
    }

    public function update($id){
        
        $schedul = Schedule::query()->find($id);
        $this->schedul=$schedul;
        $this->route_id=$schedul->route_id;
        $this->day_of_week=$schedul->day_of_week;
        $this->departure_time=$schedul->departure_time;
        $this->arrival_time=$schedul->arrival_time;
    }

    public function cancel(){
        $this->schedul=null;
        $this->route_id=null;
        $this->day_of_week=null;
        $this->departure_time=null;
        $this->arrival_time=null;
    }
}
