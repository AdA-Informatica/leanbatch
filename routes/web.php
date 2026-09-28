<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\PythonController;

Route::get('/python', [PythonController::class, 'index']);
Route::get('/', HomeController::class)->name('home');
