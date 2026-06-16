<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        "user_id",
        "payment_id",
        "seat_id",
        "trip_id",
        "booking_time",
        "status"
    ];

    public function user(){
       return $this->belongsTo(User::class);  
    }
    public function trip(){
        return $this->belongsTo(Trip::class);  
     }
     public function seat(){
        return $this->belongsTo(Seat::class);  
     }
     public function payment(){
        return $this->belongsTo(Payment::class);  
     }
     public function bus(){
        return $this->belongsTo(Bus::class);  
     }

     public function price(){
        return $this->belongsTo(Price::class);  
     }
     public function route(){
        return $this->belongsTo(Route::class);  
     }
     

}
