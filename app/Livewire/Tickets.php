<?php

namespace App\Livewire;

use App\Models\Ticket;
use Livewire\Component;
use Illuminate\Support\Facades\Schema;

class Tickets extends Component
{
    public $orderDirection="asc";
    public $orderBy="id";
    public $perPage=5;
    public $search;


    public $field = [];

    public $booking_id,$ticket_number,$issue_date;

    public $ticket;
    public $namebut="Сохранить";
    
    protected $rules =[
        "booking_id" =>'numeric',
        "ticket_number"=>'numeric',
        "issue_date"=>'date',

    ];

    public function mount()
    {
        $this->field = $this->getField();
    }

    public function getField()
    {
        $columns = Schema::getColumnListing('tickets');
        $field = [];

        foreach ($columns as $column) {
            $type = Schema::getColumnType('tickets', $column);
            $field[$column] = $type;
        }

        return $field;
    }



    public function render()
    {
        $search = '%' . $this->search . '%';
        $tickets = Ticket::withTrashed()
        ->where("ticket_number", "like", $search)
        ->orderBY($this->orderBy, $this->orderDirection)->paginate($this->perPage);
        return view('livewire.tickets', ['tickets'=>$tickets, 'field' => $this->field,'namebut'=>$this->namebut ])->layout('layouts.app');
    }

    public function delete($id){
        $ticket = Ticket::query()->find($id);
        $ticket->delete();
    }

    public function restore($id){
        $ticket = Ticket::onlyTrashed()->find($id);
        $ticket->restore();
    }

    public function store(){

        if($this->ticket){
            $this->ticket->update($this->validate());
            $this->ticket=null;
        }else{
            //$this->namebut="Создать";
            Ticket::create($this->validate());
        }
        
        $this->booking_id=null;
        $this->ticket_number=null;
        $this->issue_date=null;

    }

    public function update($id){
        
        $ticket = Ticket::query()->find($id);
        $this->ticket=$ticket;
        $this->booking_id=$ticket->booking_id;
        $this->ticket_number=$ticket->ticket_number;
        $this->issue_date=$ticket->issue_date;

    }

    public function cancel(){
        $this->ticket=null;
        $this->booking_id=null;
        $this->ticket_number=null;
        $this->issue_date=null;
    }
}
