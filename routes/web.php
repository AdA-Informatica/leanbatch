<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\PythonController;

Route::get('/python', [PythonController::class, 'index']);
