<?php

use App\Http\Controllers\Ingredient\IngredientDetailsController;
use App\Http\Controllers\RecommenderController;
use App\Http\Controllers\RecommendedRecipeController;
use App\Http\Controllers\ScanHistoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\Authentication\ChangePasswordController;
use App\Http\Controllers\Authentication\EditProfileController;
use App\Http\Controllers\Authentication\LoginController;
use App\Http\Controllers\Authentication\LogoutController;
use App\Http\Controllers\Authentication\RegisterController;
use App\Http\Controllers\Authentication\ShowRegisterController;
use App\Http\Controllers\WeekMenuController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/home');

Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::view('/installeren', 'installeren')->name('pwa.install');

    Route::get('/ingredients', [IngredientController::class, 'index'])->name('ingredients');
    Route::get('/ingredients/details/{id}', IngredientDetailsController::class)
        ->where('id', '[0-9]{8,14}')
        ->name('ingredients.details');

    Route::get('/recipes', [RecipeController::class, 'index'])->name('recipes');
    Route::delete('/recipes/{recipe}', [RecipeController::class, 'destroy'])->name('recipes.destroy');
    Route::get('/recipes/{recipe}/edit', [RecipeController::class, 'edit'])->name('recipes.edit');
    Route::view('/recipes/create', 'recipes.create')->name('recipes.create');

    Route::get('/tags', [TagController::class, 'index'])->name('tags');
    Route::resource('tags', TagController::class)->only(['store', 'update', 'destroy']);

    Route::get('/recommendations', [RecommenderController::class, 'show'])->name('recommendations');
    Route::post('/recommendations/refresh', [RecommenderController::class, 'refresh'])->name('recommendations.refresh');

    Route::get('/recommendations/recipes/{recipeId}', [RecommendedRecipeController::class, 'show'])
        ->name('recommendations.recipe');

    Route::post('/recommendations/recipes/{recipeId}/ignore', [RecommendedRecipeController::class, 'ignore'])
        ->name('recommendations.recipe.ignore');

    Route::delete('/recommendations/events', [RecommenderController::class, 'resetEvents'])
        ->name('recommendations.events.reset');

    Route::view('/scan', 'scan')->name('scan');
    Route::get('/scan/history', [ScanHistoryController::class, 'index'])->name('scan.history');
    Route::get('/scan/history/{id}', [ScanHistoryController::class, 'show'])->name('scan.history.show');

    Route::get('/weekly-menu', [WeekMenuController::class, 'index'])->name('weekly-menu');
    Route::post('/weekly-menu/meals', [WeekMenuController::class, 'addMeal'])->name('weekly-menu.meals.add');
    Route::post('/weekly-menu/meals/portions', [WeekMenuController::class, 'updatePortions'])->name('weekly-menu.meals.portions');
    Route::post('/weekly-menu/meals/remove', [WeekMenuController::class, 'removeMeal'])->name('weekly-menu.meals.remove');
    Route::post('/weekly-menu/clear', [WeekMenuController::class, 'clear'])->name('weekly-menu.clear');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::get('/profile/edit', [EditProfileController::class, 'show'])->name('profile.edit');
    Route::post('/profile/edit', [EditProfileController::class, 'update'])->name('profile.update');

    Route::get('/profile/change-password', [ChangePasswordController::class, 'show'])
        ->name('profile.password.edit');
    Route::post('/profile/change-password', [ChangePasswordController::class, 'update'])
        ->name('profile.password');
});

Route::view('/login', 'authetication.login')->name('login');
Route::post('/login', LoginController::class);

Route::get('/register', ShowRegisterController::class)->name('register');
Route::post('/register', RegisterController::class);

Route::post('/logout', LogoutController::class)->name('logout');
