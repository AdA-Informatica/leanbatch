<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PythonController;

Route::get('/', function () {
    return view('app');
});

Route::get('/python', [PythonController::class, 'index']);
