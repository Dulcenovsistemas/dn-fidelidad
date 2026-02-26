<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/escaner', function () {
    return view('fidelidad.escaner');
});