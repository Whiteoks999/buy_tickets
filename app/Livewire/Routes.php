<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Route;
use Illuminate\Support\Facades\Schema;

class Routes extends Component
{
    public $orderDirection="asc";
    public $orderBy="id";
    public $perPage=5;
    public $search;

    public $field = [];

    public $route_number,$departure_city,$arrival_city;

    public $route;
    public $namebut="Сохранить";
    
    protected $rules =[
        "route_number" =>'numeric',
        "departure_city"=>'string',
        "arrival_city"=>'string'
    ];

    public function mount()
    {
        $this->field = $this->getField();
    }

    public function getField()
    {
        $columns = Schema::getColumnListing('routes'); // замените 'trips' на имя вашей таблицы
        $field = [];

        foreach ($columns as $column) {
            $type = Schema::getColumnType('routes', $column);
            $field[$column] = $type;
        }

        return $field;
    }

    public function render()
    {
        $search = '%' . $this->search . '%';
        $routes = Route::withTrashed()
        ->where("departure_city", "like", $search)
        ->orderBY($this->orderBy, $this->orderDirection)->paginate($this->perPage);
        return view('livewire.routes', ['routes'=>$routes, 'field' => $this->field,'namebut'=>$this->namebut ])->layout('layouts.app');
    }

    public function delete($id){
        $route = Route::query()->find($id);
        $route->delete();
    }

    public function restore($id){
        $route = Route::onlyTrashed()->find($id);
        $route->restore();
    }

    public function store(){

        if($this->route){
            $this->route->update($this->validate());
            $this->route=null;
        }else{
            //$this->namebut="Создать";
            Route::create($this->validate());
        }
        
        $this->route_number=null;
        $this->departure_city=null;
        $this->arrival_city=null;
  
    }

    public function update($id){
        
        $route = Route::query()->find($id);
        $this->route=$route;
        $this->route_number=$route->route_number;
        $this->departure_city=$route->departure_city;
        $this->arrival_city=$route->arrival_city;
    }

    public function cancel(){
        $this->route=null;
        $this->route_number=null;
        $this->departure_city=null;
        $this->arrival_city=null;
    }
}
