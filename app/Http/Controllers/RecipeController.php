<?php

namespace App\Http\Controllers;

use App\Models\Recipe;

class RecipeController extends Controller
{
    public function index()
    {
        $recipes = Recipe::where('account_id', (string)auth()->id())
            ->latest()
            ->get();

        return view('recipes', ['recipes' => $recipes]);
    }
}
