<?php

use App\Http\Controllers\Authentication\LoginController;
use App\Http\Controllers\Authentication\RegisterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PythonController;

Route::redirect('/', '/home');

Route::middleware('auth')->group(function () {
    Route::get('/home', function () {
        return 'Hoofdpagina';
    })->name('home');
});

// Authentication:
Route::get('/login', function () {
    return view('authetication.login');
})->name('login');
Route::post('/login', LoginController::class);

Route::get('/register', function () {
    return view('authetication.register');
})->name('register');
Route::post('/register', RegisterController::class);

// TODO: Remove this, only for testing purposes.
Route::get('/python', [PythonController::class, 'index']);
