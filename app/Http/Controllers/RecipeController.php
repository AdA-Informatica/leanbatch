<?php

namespace App\Http\Controllers;

use App\Mapper\RecipeMapper;
use App\Models\Recipe;
use App\Models\Recommendation;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class RecipeController extends Controller
{
    public function __construct(
        private readonly RecipeMapper $recipeMapper
    ) {
    }

    public function index(): View
    {
        // Het overzicht bezoeken beëindigt een eventuele edit-sessie (annuleren).
        if (session()->has('recipe_edit')) {
            session()->forget(['recipe_edit', 'recipe_basket']);
        }

        $recipes = Recipe::where('account_id', (string) auth()->id())
            ->latest()
            ->get()
            ->map(fn (Recipe $recipe) => $this->recipeMapper->map($recipe));

        return view('recipes', ['recipes' => $recipes]);
    }

    public function edit(string $recipe): View
    {
        $recipe = Recipe::findOrFail($recipe);

        abort_unless($recipe->account_id === (string) auth()->id(), 403);

        return view('recipes.edit', ['recipe' => $recipe]);
    }

    public function destroy(string $recipe): RedirectResponse
    {
        $recipe = Recipe::findOrFail($recipe);

        // Alleen de eigenaar mag verwijderen.
        abort_unless($recipe->account_id === (string) auth()->id(), 403);

        // Aanbevelingen die naar dit recept verwijzen ook weghalen.
        Recommendation::whereIn('recipe_id', [(string) $recipe->getKey(), $recipe->getKey()])
            ->delete();

        $recipe->delete();

        return redirect()
            ->route('recipes')
            ->with('status', 'Recept verwijderd.');
    }
}
