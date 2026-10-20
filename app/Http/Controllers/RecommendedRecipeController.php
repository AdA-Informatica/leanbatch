<?php

namespace App\Http\Controllers;

use App\Mapper\RecipeMapper;
use App\Models\Recipe;
use App\Models\Recommendation;
use Illuminate\Contracts\View\View;

final class RecommendedRecipeController extends Controller
{
    public function __construct(
        private readonly RecipeMapper $recipeMapper,
    ) {
    }

    public function show(string $recipeId): View
    {
        $recommendation = Recommendation::where('account_id', (string) auth()->id())
            ->where('recipe_id', $recipeId)
            ->firstOrFail();

        $recipe = Recipe::findOrFail($recipeId);

        $rawIngredients = $recipe->ingredients ?? [];
        $rawIngredients = is_array($rawIngredients) ? $rawIngredients : [];

        $ingredients = array_map(
            static fn (mixed $ingredient): string => is_array($ingredient)
                ? (string) ($ingredient['name'] ?? 'Ingrediënt')
                : (is_scalar($ingredient) ? (string) $ingredient : 'Ingrediënt'),
            $rawIngredients,
        );

        $ingredientCount = count($ingredients);

        $tags = $recipe->tags ?? [];
        $tags = is_array($tags) ? $tags : [];

        $ingredientMatches = (int) ($recommendation->matching_ingredients ?? 0);
        $tagMatches = (int) ($recommendation->matching_tags ?? 0);
        $totalMatches = $ingredientMatches + $tagMatches;
        $modelVersion = $recommendation->model_version ?? 'onbekend';

        /** @var Recipe $recipe */
        $recipeDetails = $this->recipeMapper->map($recipe);

        return view('recipes.recommendation-details', compact(
            'recipe',
            'recipeDetails',
            'ingredients',
            'ingredientCount',
            'tags',
            'ingredientMatches',
            'tagMatches',
            'totalMatches',
            'modelVersion',
        ));
    }
}
