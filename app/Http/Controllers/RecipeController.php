<?php

namespace App\Http\Controllers;

use App\Mapper\RecipeMapper;
use App\Models\Recipe;
use Illuminate\Contracts\View\View;

class RecipeController extends Controller
{
    public function __construct(
        private readonly RecipeMapper $recipeMapper
    ) {
    }

    public function index(): View
    {
        $recipes = Recipe::where('account_id', (string) auth()->id())
            ->latest()
            ->get()
            ->map(fn (Recipe $recipe) => $this->recipeMapper->map($recipe));

        return view('recipes', ['recipes' => $recipes]);
    }
}
