<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PythonController;
use App\Http\Controllers\ProfileController;

Route::redirect('/', '/home');
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/python', [PythonController::class, 'index']);
Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
