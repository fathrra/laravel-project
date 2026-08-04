<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return "halo fathur";
});

Route::get('/about', function () {
    return "About Us";
});