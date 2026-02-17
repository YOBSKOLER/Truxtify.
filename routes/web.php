<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
})->name('checkout'); 
Route::get('/product', function () {
    return view('product');     
})->name('product');
Route::get('/dash-client', function () {
    return view('dash-client');     
})->name('dash-client');

Route::get('/popup', function () {
    return view('partials.popup');
})->name('popup'); 
Route::get('user.index', function () {
    return view('index');
})->name('user.index');
Route::get('marchand.index', function () {
    return view('index');
})->name('marchand.index');
Route::post('home',[AuthController::class, 'CheckLogin'])->name('popup-login');
Route::post('/popup/register',[AuthController::class,'CheckRegister'])->name('popup-register');
Route::post('/', [AuthController::class,'Logout'])->name('logout');


