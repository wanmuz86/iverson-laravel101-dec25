<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    //to define the column/properties so that it can be used to add and
    // update later -> mass assignable
    protected $fillable = ['room_id','customer_name',
    'check_in_date','check_out_date'];

    // Declare reverse relation booking to room
    public function room(){
        return $this->belongsTo(Room::class);
    }
}
