<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('app');
});

use App\Http\Controllers\PythonController;

Route::get('/python', [PythonController::class, 'index']);
