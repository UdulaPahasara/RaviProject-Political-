<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/about-ravi', function () {
    return view('aboutRavi');
});
