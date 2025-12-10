<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    //
    // Define the name of column/ property in the class
    protected $fillable = ['name','location'];

    // To define the relation 1-many between hotel and rooms
    // 1 hotel has many rooms
    // In parent , declare hasMany child
    public function rooms(){
        return $this->hasMany(Room::class);
    }

    // plural
    // to define many to many relation between hotel and amenity
    // in both we declare belongsToMany
    public function amenities(){
        return $this->belongsToMany(Amenity::class);
    }


}
