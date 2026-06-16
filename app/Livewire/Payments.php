<?php

namespace App\Livewire;

use App\Models\Payment;
use Livewire\Component;
use Illuminate\Support\Facades\Schema;

class Payments extends Component
{
    public $orderDirection="asc";
    public $orderBy="id";
   
    public $perPage=5;
    public $search;

    public $field = [];

    public $payment_card_id,$amount,$payment_time,$payment_status;

    public $payment;
    public $namebut="Сохранить";
    
    protected $rules =[
        "payment_card_id" =>'numeric',
        "amount"=>'decimal',
        "payment_time"=>'date',
        "payment_status"=>'string'
    ];

    public function mount()
    {
        $this->field = $this->getField();
    }

    public function getField()
    {
        $columns = Schema::getColumnListing('payments'); // замените 'trips' на имя вашей таблицы
        $field = [];

        foreach ($columns as $column) {
            $type = Schema::getColumnType('payments', $column);
            $field[$column] = $type;
        }

        return $field;
    }

    public function render()
    {
        $search = '%' . $this->search . '%';
        $payments=Payment::withTrashed()
        ->where("payment_card_id", "like", $search)
        ->orderBY($this->orderBy, $this->orderDirection)->paginate($this->perPage);
        return view('livewire.payments', ['payments'=>$payments, 'field' => $this->field,'namebut'=>$this->namebut ])->layout('layouts.app');
    }

    public function delete($id){
        $payment = Payment::query()->find($id);
        $payment->delete();
    }

    public function restore($id){
        $payment = Payment::onlyTrashed()->find($id);
        $payment->restore();
    }

    public function store(){

        if($this->payment){
            $this->payment->update($this->validate());
            $this->payment=null;
        }else{
            //$this->namebut="Создать";
            Payment::create($this->validate());
        }
        $this->payment_card_id=null;
        $this->amount=null;
        $this->payment_time=null;
        $this->payment_status=null;
    }

    public function update($id){
        
        $payment = Payment::query()->find($id);
        $this->payment=$payment;
        $this->payment_card_id=$payment->payment_card_id;
        $this->amount=$payment->amount;
        $this->payment_time=$payment->payment_time;
        $this->payment_status=$payment->payment_status;
    }

    public function cancel(){
        $this->payment=null;
        $this->payment_card_id=null;
        $this->amount=null;
        $this->payment_time=null;
        $this->payment_status=null;
    }
}
