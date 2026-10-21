<?php

namespace App\Services\Recommendation;

use App\Models\UserEvent;
use App\Contracts\TasteProfileProvider;

final class RecipeTasteProfileService implements TasteProfileProvider
{
    private const array DIETS = ['vegan', 'vegetarisch', 'vis', 'vlees'];

    public function __construct(private readonly RecipeModelStoreService $storage) {}

    public function forAccount(string $accountId, ?array $tasteProfile = null): array
    {
        ['recipes' => $recipes, 'vocabulary' => $vocabulary] = $this->storage->load();

        $own = array_keys(array_filter(
            $recipes,
            fn (array $recipe): bool => $recipe['account_id'] === $accountId
        ));

        [$diet, $weights, $ignored] = $this->resolve($accountId, $recipes, $own, $vocabulary, $tasteProfile);

        $names = array_flip($vocabulary);

        return [
            'diet' => $diet,
            'weights' => array_combine(
                array_map(fn (int $index): string => $names[$index], array_keys($weights)),
                $weights
            ),
            'ignored' => $ignored,
        ];
    }

    public function resolve(
        string $accountId,
        array $recipes,
        array $own,
        array $vocabulary,
        ?array $tasteProfile,
    ): array {
        [$diet, $profileFeatures] = $this->tasteProfile($tasteProfile);
        $profileWeights = $this->buildProfileWeights($recipes, $own, $vocabulary, $profileFeatures);
        $matchProfileIndexes = array_keys($profileWeights);

        [$profileWeights, $ignoredRecipeIds] = $this->applyEvents($accountId, $recipes, $profileWeights);

        return [
            $diet,
            array_filter($profileWeights, fn (float $weight): bool => $weight > 0.0),
            $ignoredRecipeIds,
            $matchProfileIndexes,
        ];
    }

    private function buildProfileWeights(
        array $recipes,
        array $own,
        array $vocabulary,
        array $profileFeatures,
    ): array {
        $weights = [];
        $ownWithFeatures = array_filter($own, fn (int $i): bool => $recipes[$i]['features'] !== []);

        if ($ownWithFeatures !== []) {
            $counts = [];

            foreach ($own as $i) {
                foreach ($recipes[$i]['features'] as $index) {
                    $counts[$index] = ($counts[$index] ?? 0) + 1;
                }
            }

            foreach ($counts as $index => $count) {
                if ($count * 2 >= count($own)) {
                    $weights[$index] = 1.0;
                }
            }
        } else {
            foreach ($profileFeatures as $feature) {
                if (isset($vocabulary[$feature])) {
                    $weights[$vocabulary[$feature]] = 1.0;
                }
            }
        }

        return $weights;
    }

    private function applyEvents(string $accountId, array $recipes, array $profileWeights): array
    {
        $recipesById = [];

        foreach ($recipes as $recipe) {
            $recipesById[$recipe['id']] = $recipe;
        }

        $latestByRecipe = [];

        foreach (
            UserEvent::where('account_id', $accountId)
                ->orderBy('updated_at')
                ->get(['recipe_id', 'type']) as $event
        ) {
            $latestByRecipe[(string) $event->recipe_id] = (string) $event->type;
        }

        $ignoredRecipeIds = [];

        foreach ($latestByRecipe as $recipeId => $type) {
            if (! isset($recipesById[$recipeId])) {
                continue;
            }

            if ($type === UserEvent::TYPE_LOOKED_AT) {
                $adjustment = 0.25;
            } elseif ($type === UserEvent::TYPE_IGNORED) {
                $adjustment = -0.50;
                $ignoredRecipeIds[] = $recipeId;
            } else {
                continue;
            }

            foreach ($recipesById[$recipeId]['features'] as $index) {
                $profileWeights[$index] = max(
                    0.0,
                    min(1.0, ($profileWeights[$index] ?? 0.0) + $adjustment)
                );
            }
        }

        return [$profileWeights, $ignoredRecipeIds];
    }

    public function matchesDiet(array $tags, ?string $diet): bool
    {
        if ($diet === null) {
            return true;
        }

        $recipeDiets = array_intersect($tags, self::DIETS);

        if ($recipeDiets === []) {
            return false;
        }

        $limit = array_search($diet, self::DIETS, true);

        foreach ($recipeDiets as $recipeDiet) {
            if (array_search($recipeDiet, self::DIETS, true) <= $limit) {
                return true;
            }
        }

        return false;
    }

    private function tasteProfile(?array $tasteProfile): array
    {
        if ($tasteProfile === null) {
            return [null, []];
        }

        $diet = $tasteProfile['diet'] ?? null;

        if (! in_array($diet, self::DIETS, true)) {
            $diet = null;
        }

        $features = [];

        foreach (is_array($tasteProfile['preferences'] ?? null) ? $tasteProfile['preferences'] : [] as $preference) {
            $preference = $this->normalize($preference);

            if ($preference !== '') {
                $features["tag:$preference"] = true;
            }
        }

        if ($diet !== null) {
            $features["tag:$diet"] = true;
        }

        return [$diet, array_keys($features)];
    }

    private function normalize(mixed $value): string
    {
        return is_scalar($value) ? mb_strtolower(trim((string) $value)) : '';
    }
}
