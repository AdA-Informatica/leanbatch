<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Home;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\PythonController;

Route::get('/python', [PythonController::class, 'index']);
Route::get('/', Home::class)->name('home');
