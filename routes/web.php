<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');  
});

Route::get('/home', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/kesukaan', function () {
    return view('kesukaan');
});

Route::get('/kontak', function () {
    return view('kontak');
});