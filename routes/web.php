<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TesteResController;

Route::get('/', function () {
    return view('welcome');
});

//Route::resource('aula4', TesteResController::class);
Route::resource('aula2606', TesteResController::class);
