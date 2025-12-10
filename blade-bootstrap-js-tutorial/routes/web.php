<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    // Pass pageTitle variable to the view
    $pageTitle = 'Welcome to Blade with Bootstrap';
    $user = "Wanmuz";
    // $user = null;

    // Create array of items and passed it to the blade/ view
    $items = ["Item 1", "Item 2", "Item 3", "Item 4"];
    return view('welcome', compact('pageTitle','user','items'));
});




// Middleware is the mechanism that protecting our page to be accessed by
// authenticated user and verified
// dashboard and profile can only be accessed if user is logged in

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('categories',CategoryController::class)
->middleware(['auth','verified']);

Route::resource('products', ProductController::class)
->middleware(['auth','verified']);

require __DIR__.'/auth.php';
