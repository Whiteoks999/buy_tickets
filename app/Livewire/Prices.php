<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Price;
use Illuminate\Support\Facades\Schema;
class Prices extends Component
{
    public $orderDirection="asc";
    public $orderBy="id";
  
    public $perPage=5;
    public $search;

    public $field = [];

    public $trip_id,$amount,$currency;

    public $price;
    public $namebut="Сохранить";
    
    protected $rules =[
        "trip_id" =>'numeric',
        "amount"=>'numeric',
        "currency"=>'',
    ];

    public function mount()
    {
        $this->field = $this->getField();
    }

    public function getField()
    {
        $columns = Schema::getColumnListing('prices'); // замените 'trips' на имя вашей таблицы
        $field = [];

        foreach ($columns as $column) {
            $type = Schema::getColumnType('prices', $column);
            $field[$column] = $type;
        }

        return $field;
    }

    public function render()
    {
        $search = '%' . $this->search . '%';
        $prices = Price::withTrashed()
        ->where("amount", "like", $search)
        ->orderBY($this->orderBy, $this->orderDirection)->paginate($this->perPage);
        return view('livewire.prices', ['prices'=>$prices, 'field' => $this->field,'namebut'=>$this->namebut ])->layout('layouts.app');
    }

    public function delete($id){
        $price = Price::query()->find($id);
        $price->delete();
    }

    public function restore($id){
        $price = Price::onlyTrashed()->find($id);
        $price->restore();
    }

    public function store(){

        if($this->price){
            $this->price->update($this->validate());
            $this->price=null;
        }else{
            //$this->namebut="Создать";
            Price::create($this->validate());
        }
        
        $this->trip_id=null;
        $this->amount=null;
        $this->currency=null;
    }

    public function update($id){
        
        $price = Price::query()->find($id);
        $this->price=$price;
        $this->trip_id=$price->trip_id;
        $this->amount=$price->amount;
        $this->currency=$price->currency;
    }


    public function cancel(){
        $this->price=null;
        $this->trip_id=null;
        $this->amount=null;
        $this->currency=null;
    }
}
