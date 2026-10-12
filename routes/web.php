<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\RecommenderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\Authentication\ChangePasswordController;
use App\Http\Controllers\Authentication\LoginController;
use App\Http\Controllers\Authentication\LogoutController;
use App\Http\Controllers\Authentication\RegisterController;
use App\Http\Controllers\Authentication\EditProfileController;

Route::redirect('/', '/home');

Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/ingredients', [IngredientController::class, 'index'])->name('ingredients');
    Route::get('/recipes', [RecipeController::class, 'index'])->name('recipes');
    Route::delete('/recipes/{recipe}', [RecipeController::class, 'destroy'])->name('recipes.destroy');
    Route::get('/recipes/{recipe}/edit', [RecipeController::class, 'edit'])->name('recipes.edit');

    // Aanbevelingen bekijken en opnieuw laten berekenen.
    Route::get('/recommendations', [RecommenderController::class, 'show'])
        ->name('recommendations');

    Route::post('/recommendations/refresh', [RecommenderController::class, 'refresh'])
        ->name('recommendations.refresh');

    Route::get('/weekly-menu', function () {
        return view('weekly_menu');
    })->name('weekly-menu');
    Route::view('/recipes/create', 'recipes.create')->name('recipes.create');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::get('/profile/edit', [EditProfileController::class, 'show'])->name('profile.edit');
    Route::post('/profile/edit', [EditProfileController::class, 'update'])->name('profile.update');

    // Wachtwoord wijzigen
    Route::get('/profile/change-password', [ChangePasswordController::class, 'show'])
        ->name('profile.password.edit');
    Route::post('/profile/change-password', [ChangePasswordController::class, 'update'])
        ->name('profile.password');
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

Route::post('/logout', LogoutController::class)->name('logout');

// TODO: Remove this, only for testing purposes.
Route::get('/python', [RecommenderController::class, 'index']);
