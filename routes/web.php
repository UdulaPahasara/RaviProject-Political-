<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/about-ravi', function () {
    return view('aboutRavi');
});

Route::get('/gallery', function () {
    return view('gallery');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/media', function () {
    return view('media');
});

Route::get('/services', function () {
    return view('services');
});
