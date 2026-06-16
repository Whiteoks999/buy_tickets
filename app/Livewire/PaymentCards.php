<?php

namespace App\Livewire;
use Illuminate\Support\Facades\Schema;
use App\Models\Payment_card;
use Livewire\Component;

class PaymentCards extends Component
{ 
    public $orderDirection="asc";
    public $orderBy="id";
   
    public $perPage=5;

    public $search;


    public $field = [];

    public $user_id,$number,$expiration_date,$cvv,$status;

    public $payment_card;
    public $namebut="Сохранить";
    
    protected $rules =[
        "user_id" =>'numeric',
        "number"=>'numeric',
        "expiration_date"=>'date',
        "cvv"=>'numeric',
"status"=>'string',

    ];

    public function mount()
    {
        $this->field = $this->getField();
    }

    public function getField()
    {
        $columns = Schema::getColumnListing('payment_cards'); // замените 'trips' на имя вашей таблицы
        $field = [];

        foreach ($columns as $column) {
            $type = Schema::getColumnType('payment_cards', $column);
            $field[$column] = $type;
        }

        return $field;
    }

    public function render()
    {
        $search = '%' . $this->search . '%';
        $payment_cards=Payment_card::withTrashed()
        ->where("user_id", "like", $search)
        ->orderBY($this->orderBy, $this->orderDirection)->paginate($this->perPage);
        return view('livewire.payment-cards', ['payment_cards'=>$payment_cards, 'field' => $this->field,'namebut'=>$this->namebut ])->layout('layouts.app');
    }

    public function delete($id){
        $payment_card = Payment_card::query()->find($id);
        $payment_card->delete();
    }

    public function restore($id){
        $payment_card = Payment_card::onlyTrashed()->find($id);
        $payment_card->restore();
    }

    public function store(){

        if($this->payment_card){
            $this->payment_card->update($this->validate());
            $this->payment_card=null;
        }else{
            //$this->namebut="Создать";
            Payment_card::create($this->validate());
        }

        $this->user_id=null;
        $this->number=null;
        $this->expiration_date=null;
        $this->cvv=null;
        $this->status=null;
    }

    public function update($id){
        
        $payment_card = Payment_card::query()->find($id);
        $this->payment_card=$payment_card;
        $this->user_id=$payment_card->user_id;
        $this->number=$payment_card->rounumbert_id;
        $this->expiration_date=$payment_card->expiration_date;
        $this->cvv=$payment_card->cvv;
        $this->status=$payment_card->status;
    }

    public function cancel(){
        $this->payment_card=null;
        $this->user_id=null;
        $this->number=null;
        $this->expiration_date=null;
        $this->cvv=null;
        $this->status=null;
    }
}
