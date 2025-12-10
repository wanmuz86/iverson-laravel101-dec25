<?php

use Illuminate\Support\Facades\Route;
// Import HomeController file from App\Http\Controllers namespace/folder
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\HelloController;

Route::get('/', [HomeController::class,'index']);

// HTTP methods
// GET [read], POST [create], PUT [edit], DELETE [delete]
// 'index' refer to the method name in AboutController class
Route::get('/about', [AboutController::class,'index']);

// We pass argument as part of the url
// /hello/wan , /hello/alice

// Route::get('/hello/{name}', function($name){
//     // pass the name to hello.blade.php
//     // {name} needs to be the same as $name, and $name
//     return view('hello',['name'=> $name]);
// });

Route::get('/hello/{name}',[HelloController::class,'index']);
