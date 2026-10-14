<?php

namespace App\Mapper;

use App\Models\Recipe;

/**
 * Verantwoordelijk voor het mappen van een Recipe model naar een array
 * die gebruikt kan worden in de views.
 *
 * Via dependency injection gebruiken in controllers/service klasse.
 */
final class RecipeMapper
{
    private const int PREVIEW_COUNT = 3;

    public function map(Recipe $recipe): array
    {
        $ingredients = collect($recipe->ingredients ?? []);

        return [
            'id' => (string) $recipe->getKey(),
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
