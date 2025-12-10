<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Amenity extends Model
{
    //
    protected $fillable = ['name'];


     // plural
    // to define many to many relation between hotel and amenity
    // in both we declare belongsToMany
    public function hotels(){
        return $this->belongsToMany(Hotel::class);
    }
}
