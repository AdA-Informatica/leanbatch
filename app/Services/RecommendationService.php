<?php

namespace App\Services;

use App\Models\Recipe;
use App\Models\Recommendation;
use App\Services\Recommendation\RecipeModelService;
use JsonException;
use RuntimeException;

// Readonly: de eigenschappen kunnen na het aanmaken niet meer veranderen.
final readonly class RecommendationService
{
    public function __construct(
        private RecipeModelService $recipeModelService,
    ) {}

    /**
     * Traint het model op alle recepten. Geeft het aantal recepten terug (0 = niets getraind).
     * @throws JsonException
     */
    public function train(): int
    {
        $recipes = Recipe::all()
            ->map(fn (Recipe $recipe): array => [
                'id' => (string) $recipe->getKey(),
                'account_id' => (string) $recipe->account_id,
                'ingredients' => $recipe->ingredients ?? [],
                'tags' => $recipe->tags ?? [],
            ])
            ->all();

        if ($recipes === []) {
            return 0;
        }

        $this->recipeModelService->fit($recipes);

        return count($recipes);
    }

    /**
     * Berekent nieuwe aanbevelingen en vervangt de opgeslagen aanbevelingen.
     * Geeft het aantal opgeslagen resultaten terug (0 = niets gewijzigd).
     *
     * @param array<string, mixed>|null $tasteProfile
     * @throws JsonException
     */
    public function refresh(string $accountId, ?array $tasteProfile): int
    {
        $results = $this->recommend($accountId, $tasteProfile);

        // Laat bestaande aanbevelingen staan als er niets gevonden is.
        if ($results === []) {
            return 0;
        }

        Recommendation::where('account_id', $accountId)->delete();

        foreach ($results as $result) {
            Recommendation::create([
                'account_id' => $accountId,
                'recipe_id' => $result['recipe_id'],
                'score' => $result['score'],
                'type' => $result['type'],
                'model_version' => $result['model_version'],
                'matching_ingredients' => $result['matching_ingredients'],
                'matching_tags' => $result['matching_tags'],
                'calculated_at' => now(),
            ]);
        }

        return count($results);
    }

    /**
     * Haalt aanbevelingen op en traint het model eerst als het nog niet getraind is.
     *
     * @param array<string, mixed>|null $tasteProfile
     * @return array<int, array<string, mixed>>
     * @throws JsonException
     */
    private function recommend(string $accountId, ?array $tasteProfile): array
    {
        try {
            return $this->recipeModelService->recommend($accountId, 5, 5, $tasteProfile);
        } catch (RuntimeException) {
            // Model nog niet getraind: train het en probeer het opnieuw.
            if ($this->train() === 0) {
                return [];
            }

            return $this->recipeModelService->recommend($accountId, 5, 5, $tasteProfile);
        }
    }
}
