<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MetasController;

Route::get('/', function () {
    return view('welcome');
});


Route::resource('metas', MetasController::class);