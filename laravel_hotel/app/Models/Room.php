<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    //
    protected $fillable = ['hotel_id','room_type','price'];

    // Declare the reverse relation 1 to many of Hotel and Room
    // 1 Room belongs To a Hotel
    public function hotel(){
        return $this->belongsTo(Hotel::class);
    }

    // Declare the relation 1 to many Room and Booking
    // 1 Room has Many Booking
    public function bookings(){
        return $this->hasMany(Booking::class);
    }
}
