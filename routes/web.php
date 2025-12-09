<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Rota de teste sem CSRF


Route::get('/', function () {
    return view('welcome');
});
