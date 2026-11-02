<?php

namespace App\Services\Recommendation;

use App\Models\Recipe;
use Illuminate\Support\Str;

class OwnRecipeStats
{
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
            'tagShares' => $total > 0 ? array_map(fn (int $count): float => $count / $total, $tagCounts) : [],
        ];
    }
}
