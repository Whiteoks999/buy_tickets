<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Schema;
use App\Models\User;

class Users extends Component
{
    use WithPagination;

    public $orderDirection="asc";
    public $orderBy="id";
    public $perPage=5;

    public $search;

    public $field = [];

    public $name,$email,$status,$date_of_birth, $password;

    public $user;
    public $namebut="Сохранить";
    
    protected $rules =[
        "name" =>'string',
        "email"=>'string',
        "status"=>'string',
        "date_of_birth"=>'date',
        "password"=>'required'
    ];

    public function mount()
    {
        $this->field = $this->getField();
    }

    public function getField()
    {
        $columns = Schema::getColumnListing('users'); // замените 'trips' на имя вашей таблицы
        $field = [];

        foreach ($columns as $column) {
            $type = Schema::getColumnType('users', $column);
            $field[$column] = $type;
        }

        return $field;
    }



    public function render()
    {
       // dd((new Trip())->getFillable());

        $search = '%' . $this->search . '%';
        $users = User::withTrashed()
        ->where("name", "like", $search)
        ->orderBY($this->orderBy, $this->orderDirection)
        ->paginate($this->perPage);
        return view('livewire.users',['users'=>$users, 'field' => $this->field,'namebut'=>$this->namebut ])->layout('layouts.app');
    }

    public function delete($id){
        $user = User::query()->find($id);
        $user->delete();
    }

    
    public function restore($id){
        $user = User::onlyTrashed()->find($id);
        $user->restore();
    }

    public function store(){

        if($this->user){
            $this->user->update($this->validate());
            $this->user=null;
        }else{
            //$this->namebut="Создать";
            User::create($this->validate());
        }

        $this->name=null;
        $this->email=null;
        $this->status=null;
        $this->date_of_birth=null;
        $this->password=null;
    }

    public function update($id){
        
        $user = User::query()->find($id);
        $this->user=$user;
        $this->name=$user->name;
        $this->email=$user->email;
        $this->status=$user->status;
        $this->date_of_birth=$user->date_of_birth;
        $this->password=$user->password;
    }

    public function cancel(){
        $this->user=null;
        $this->name=null;
        $this->email=null;
        $this->status=null;
        $this->date_of_birth=null;
        $this->password=null;
    }
}
