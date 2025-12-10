<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HelloController extends Controller
{
    //

    public function index($name){
        // ["name"=>$name]
        // key -> value
        // key - used by blade.php to retrieve
        //  value - come from route
        // compact('name') => ["name"=>$name]; (shortcut)
        return view('hello',compact('name'));
    }
}
