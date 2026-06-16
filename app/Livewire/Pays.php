<?php

namespace App\Livewire;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Payment_card;
use App\Models\Price;
use App\Models\Seat;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

use Livewire\Component;

class Pays extends Component
{
public $confirm = true;
    public $time;
    public $timeLeft=10;
    
    public $dateBooking;

    public $isback=false;

    public $message;

    public $number,$expiration_date,$cvv;

    public $timer=true;

    protected $rules =[
        "number"=>'numeric',
        "expiration_date"=>'date',
        "cvv"=>'numeric'
    ];


    public function render()
    {
        sleep(1);
        $this->dateBooking=Booking::query()->where("user_id","=",Auth::id())->orderBY('updated_at', 'desc')->first();
        
        if($this->dateBooking->status==true){
            //dd($this->dateBooking->status);
            $this->setMessage("Спасибо за покупку!Вы можете вернуться на главную страницу");
        }elseif($this->dateBooking->status==false&&$this->dateBooking->status!=null){
            //dd($this->dateBooking->status);
            $this->setMessage("Что-то пошло не так!Вы можете вернуться на главную страницу");
        }
        return view('livewire.pays',["isback"=>$this->isback, 'confirm' => $this->confirm,"dateBooking"=>$this->dateBooking])->layout('layouts.app');
    }


    public function sendData(){
        $originalTime = strtotime($this->dateBooking->booking_time);
        $newTime = strtotime("+5 minutes", $originalTime);
        $date = date("Y-m-d H:i:s", $newTime);
        $arrBooking=Booking::query()->where("user_id","=",Auth::id())->where("updated_at", "=",$this->dateBooking->updated_at)->get();
        if(date("Y-m-d H:i:s",strtotime("+4 hours"))>$date){
            $this->setMessage("К сожалению время вышло!");

            foreach($arrBooking as $booking){
                $this->updateBookingStatus($booking,false);
                $seat = Seat::query()->where("id","=",$booking->seat_id)->orderBY('updated_at', 'desc')->first();
                $seat->update(["is_available"=>true]);
            }
        }else{
            foreach($arrBooking as $booking){

                $ticket_number=rand(1, 100000);
                $date=date("Y-m-d H:i:s",strtotime("+4 hours"));
                $num=$this->number;
                $payment_card=Payment_card::query()->where("number","=",$num)->where("user_id","=",Auth::id())->first();
                $price=Price::query()->where("trip_id","=",$booking->trip_id)->orderBY('updated_at', 'desc')->first();    
                
                $chance=true;

                if(rand(1, 100)<10){
                    $chance=false;
                    $this->setMessage("Оплата не прошла!");
                }


                if(!$payment_card){

                    $this->validate();
                    if ($this->number && $this->expiration_date && $this->cvv) {
                        Payment_card::create([
                            "number" => $this->number,
                            "expiration_date" => $this->expiration_date,
                            "cvv" => $this->cvv,
                            "user_id" => Auth::id(),
                            "status"=>true
                        ]);
                    }
                    $payment_card=Payment_card::query()->where("number","=",$num)->first();
                    $this->createPayment($price->amount,$date,$chance,$payment_card->id);
                    
                    $this->updateBookingStatus($booking,$chance);
                    
                    if($chance&&$booking->status===true){
                        $this->createTicket($ticket_number,$date, $booking->id);
                        $this->setMessage("Спасибо за покупку!");
                    }
                    $this->setAtrPaymentCard(null, null, null);

                    
                }else{
                    $this->createPayment($price->amount,$date,$chance,$payment_card->id);
                    $this->updateBookingStatus($booking,status: $chance);
                    
                    $this->setAtrPaymentCard(null, null, null);

                    if($chance&&$booking->status===true){
                        $this->createTicket($ticket_number,$date, $booking->id);
                        $this->setMessage("Спасибо за покупку!");
                    }
                    }
            }
        }
    }


    private function createTicket($num,$date, $id){
        Ticket::create(["ticket_number"=>$num, "issue_date"=>$date,"booking_id"=>$id]);
    }

    private function updateBookingStatus($booking, $status){
        $booking->update(["status"=>$status]);
    }

    private function createPayment($amount, $payment_time, $payment_status,$payment_card_id){
        Payment::create(["amount"=>$amount, "payment_time"=>$payment_time,
                    "payment_status"=>$payment_status,"payment_card_id"=>$payment_card_id]);
    }

    private function setAtrPaymentCard($number, $expiration_date, $cvv){
        $this->number=$number;
        $this->expiration_date=$expiration_date;
        $this->cvv=$cvv;
    }

    private function setMessage($message){
        $this->isback=true;
        $this->confirm=false;
        $this->timer=false;
        $this->message=$message;
    }

}
