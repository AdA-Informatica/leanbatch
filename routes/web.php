<?php

use App\Http\Controllers\Authentication\LoginController;
use App\Http\Controllers\Authentication\LogoutController;
use App\Http\Controllers\Authentication\RegisterController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PythonController;
use App\Http\Controllers\ProfileController;

Route::redirect('/', '/home');

Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
});

// Navbar toggle:
Route::post('/nav/toggle', function (Request $request) {
    Cookie::queue(Cookie::forever(
        'nav_collapsed',
        $request->cookie('nav_collapsed') === '1' ? '0' : '1'
    ));
    return back();
})->name('nav.toggle');

// Authentication:
Route::get('/login', function () {
    return view('authetication.login');
})->name('login');
Route::post('/login', LoginController::class);

Route::get('/register', function () {
    return view('authetication.register');
})->name('register');
Route::post('/register', RegisterController::class);

// TODO: Change this to POST once there's a logout button in the front-end.
Route::get('/logout', LogoutController::class)->name('logout');

// TODO: Remove this, only for testing purposes.
Route::get('/python', [PythonController::class, 'index']);
