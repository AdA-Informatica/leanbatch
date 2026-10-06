<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Contracts\View\View;

class RecipeController extends Controller
{
    private const int PREVIEW_COUNT = 3;

    public function index(): View
    {
        $recipes = Recipe::where('account_id', (string) auth()->id())
            ->latest()
            ->get()
            ->map(fn (Recipe $recipe) => $this->mapRecipe($recipe));

        return view('recipes', ['recipes' => $recipes]);
    }

    private function mapRecipe(Recipe $recipe): array
    {
        $ingredients = collect($recipe->ingredients ?? []);

        return [
            'code' => $recipe->code,
            'title' => $recipe->title,
            'cover' => $ingredients->pluck('image')->filter()->first(),
            'count' => $ingredients->count(),
            'preview' => $ingredients->pluck('name')->take(self::PREVIEW_COUNT)->implode(', '),
            'extra' => max(0, $ingredients->count() - self::PREVIEW_COUNT),
            'totals' => $recipe->totals,
            'has_pieces' => $ingredients->contains('unit', 'stuk'),
        ];
    }
}
