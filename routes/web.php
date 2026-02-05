<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
})->name('index'); 

Route::get('/shop', function () {
    return view('boutique');
})->name('boutique'); 

Route::get('/contact', function () {
    return view('contact');
})->name('contact');  

Route::get('/cart', function () {
    return view('cart');
})->name('cart'); 

Route::get('/checkout', function () {
    return view('checkout');
})->middleware('auth')->name('checkout'); 
Route::get('/product', function () {
    return view('product');     
})->name('product');
Route::get('/dash-client', function () {
    return view('dash-client');     
})->name('dash-client ');



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
