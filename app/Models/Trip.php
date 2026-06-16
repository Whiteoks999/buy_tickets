<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Trip extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        "bus_id",
        "rout_id",
        "departure_time",
        "arrival_time",
    ];


      public function bus(){
         return $this->belongsTo(Bus::class);  
      }
 
 
      public function route(){
         return $this->belongsTo(Route::class);  
      }

      public function price()
      {
          return $this->hasOne(Price::class, 'trip_id');
      }
}
