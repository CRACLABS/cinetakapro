<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/a-propos', function () {
    return view('a-propos');
});

Route::get('/services', function () {
    return view('services');
});

Route::get('/realisations', function () {
    return view('realisations');
});

Route::get('/contact', function () {
    return view('contact');
});
