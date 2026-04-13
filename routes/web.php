<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
});

Route::get('/photos', function () {
    return view('pages.photos');
});

Route::get('/contact', function () {
    return view('pages.contact');
});