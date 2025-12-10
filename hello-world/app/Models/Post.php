<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    // Declare this class contains 'title' and 'body' property
    // so later we can perform Create and Uptae operation
    protected $fillable = ['name','body'];
}
