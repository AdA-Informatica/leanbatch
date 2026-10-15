<?php

use App\Http\Controllers\BarcodeController;
use App\Http\Controllers\Ingredient\IngredientDetailsController;
use App\Http\Controllers\RecommenderController;
use Illuminate\Support\Facades\Route;
use App\Models\ScanHistory;
use App\Http\Controllers\ScanHistoryController;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecipeController;

use App\Http\Controllers\Authentication\ChangePasswordController;
use App\Http\Controllers\Authentication\EditProfileController;
use App\Http\Controllers\Authentication\LoginController;
use App\Http\Controllers\Authentication\LogoutController;
use App\Http\Controllers\Authentication\RegisterController;

/*
|--------------------------------------------------------------------------
| Redirects
|--------------------------------------------------------------------------
*/

Route::redirect('/', '/home');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/home', [HomeController::class, 'index'])
        ->name('home');
    Route::get('/ingredients', [IngredientController::class, 'index'])->name('ingredients');

    // Ingredients
    Route::get('/ingredients', [IngredientController::class, 'index'])
        ->name('ingredients');

    Route::get('/ingredients/details/{id}', IngredientDetailsController::class)
        ->where('id', '[0-9]{8,14}')
        ->name('ingredients.details');

    // Recipes
    Route::get('/recipes', [RecipeController::class, 'index'])
        ->name('recipes');
    Route::delete('/recipes/{recipe}', [RecipeController::class, 'destroy'])
        ->name('recipes.destroy');
    Route::get('/recipes/{recipe}/edit', [RecipeController::class, 'edit'])
        ->name('recipes.edit');

    Route::view('/recipes/create', 'recipes.create')
        ->name('recipes.create');

    // Recommendations
    Route::get('/recommendations', [RecommenderController::class, 'show'])
        ->name('recommendations');

    Route::post('/recommendations/refresh', [RecommenderController::class, 'refresh'])
        ->name('recommendations.refresh');

    Route::get('/scan', function () {
        return view('scan');
    })->name('scan');
    Route::post('/scan/lookup', BarcodeController::class)->name('scan.lookup');

    // Weekly menu
    Route::view('/weekly-menu', 'weekly_menu')
        ->name('weekly-menu');

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])
        ->name('profile');

    Route::get('/profile/edit', [EditProfileController::class, 'show'])
        ->name('profile.edit');

    Route::post('/profile/edit', [EditProfileController::class, 'update'])
        ->name('profile.update');

    // Password
    Route::get('/profile/change-password', [
        ChangePasswordController::class,
        'show',
    ])->name('profile.password.edit');

    Route::post('/profile/change-password', [
        ChangePasswordController::class,
        'update',
    ])->name('profile.password');

    Route::get('/scan/history', [ScanHistoryController::class, 'index'])->name('scan.history');
    Route::get('/scan/history/{id}', [ScanHistoryController::class, 'show'])->name('scan.history.show');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

// Login
Route::view('/login', 'authetication.login')
    ->name('login');

Route::post('/login', LoginController::class);

// Registration
Route::view('/register', 'authetication.register')
    ->name('register');

Route::post('/register', RegisterController::class);

// Logout
Route::post('/logout', LogoutController::class)
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Development / Testing Routes
|--------------------------------------------------------------------------
*/

// TODO: Remove this, only for testing purposes.
Route::get('/python', [RecommenderController::class, 'index']);
