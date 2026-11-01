<?php

namespace App\Services\Recommendation;

use App\Models\Recipe;
use Illuminate\Support\Str;

/**
 * Summarises one account's own recipes: how often each ingredient name
 * occurs and which share of the recipes carries each tag.
 * Kept separate from PrepScoreService so the score logic can be unit tested without MongoDB.
 */
class OwnRecipeStats
{
    /** @return array{usage: array<string, int>, tagShares: array<string, float>} */
    public function forAccount(string $accountId): array
    {
        $recipes = Recipe::where('account_id', $accountId)->get(['ingredients', 'tags']);

        $usage = [];
        $tagCounts = [];

        foreach ($recipes as $recipe) {
            $names = [];

            foreach ((array) ($recipe->ingredients ?? []) as $ingredient) {
                if (is_array($ingredient) && ! empty($ingredient['name'])) {
                    $names[Str::lower((string) $ingredient['name'])] = true;
                }
            }

            foreach (array_keys($names) as $name) {
                $usage[$name] = ($usage[$name] ?? 0) + 1;
            }

            $tags = collect((array) ($recipe->tags ?? []))
                ->filter(fn (mixed $tag): bool => is_scalar($tag))
                ->map(fn (mixed $tag): string => Str::lower(trim((string) $tag)))
                ->filter()
                ->unique();

            foreach ($tags as $tag) {
                $tagCounts[$tag] = ($tagCounts[$tag] ?? 0) + 1;
            }
        }

        $total = $recipes->count();

        return [
            'usage' => $usage,
            // Graded weight (0..1) instead of the all-or-nothing 50% threshold in the recipe recommender
            'tagShares' => $total > 0 ? array_map(fn (int $count): float => $count / $total, $tagCounts) : [],
        ];
    }
}
