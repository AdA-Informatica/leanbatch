<?php

namespace App\Services\Recommendation;

final class RecipeFeatureService
{
    private const float TAG_WEIGHT = 0.50;

    public function build(array $recipes): array
    {
        $vocabulary = [];
        $entries = [];

        foreach ($recipes as $recipe) {
            $indexes = [];

            foreach ($this->recipeFeatures($recipe) as $feature) {
                $vocabulary[$feature] ??= count($vocabulary);
                $indexes[] = $vocabulary[$feature];
            }

            $entries[] = [
                'id' => (string) $recipe['id'],
                'account_id' => (string) ($recipe['account_id'] ?? ''),
                'tags' => array_map(
                    fn (mixed $tag): string => $this->normalize($tag),
                    is_array($recipe['tags'] ?? null) ? $recipe['tags'] : []
                ),
                'features' => $indexes,
            ];
        }

        return compact('vocabulary') + ['recipes' => $entries];
    }

    public function vector(int $width, array $indexes, array $weights): array
    {
        $vector = array_fill(0, $width, 0.0);

        foreach ($indexes as $index) {
            $vector[$index] = $weights[$index];
        }

        return $vector;
    }

    public function weightedVector(
        int $width,
        array $profileWeights,
        array $weights,
    ): array {
        $vector = array_fill(0, $width, 0.0);

        foreach ($profileWeights as $index => $preference) {
            if (isset($weights[$index])) {
                $preference = max(0.0, min(1.0, (float) $preference));
                $vector[$index] = $weights[$index] * $preference;
            }
        }

        return $vector;
    }

    public function featureWeights(array $vocabulary): array
    {
        $weights = array_fill(0, count($vocabulary), 1.0);

        foreach ($vocabulary as $feature => $index) {
            if (str_starts_with($feature, 'tag:')) {
                $weights[$index] = self::TAG_WEIGHT;
            }
        }

        return $weights;
    }

    public function matchCounts(
        array $recipeFeatures,
        array $profileIndexes,
        array $featureNames,
    ): array {
        $counts = ['ingredients' => 0, 'tags' => 0];

        foreach (array_intersect($recipeFeatures, $profileIndexes) as $index) {
            $type = str_starts_with($featureNames[$index], 'tag:')
                ? 'tags'
                : 'ingredients';

            $counts[$type]++;
        }

        return $counts;
    }

    public function normalize(mixed $value): string
    {
        return is_scalar($value)
            ? mb_strtolower(trim((string) $value))
            : '';
    }

    private function recipeFeatures(array $recipe): array
    {
        $features = [];

        foreach ($recipe['ingredients'] ?? [] as $ingredient) {
            $code = is_array($ingredient) ? ($ingredient['code'] ?? null) : null;

            if ($code !== null && $code !== '' && $code !== false) {
                $features["ingredient:$code"] = true;
            }
        }

        foreach ($recipe['tags'] ?? [] as $tag) {
            $tag = $this->normalize($tag);

            if ($tag !== '') {
                $features["tag:$tag"] = true;
            }
        }

        return array_keys($features);
    }
}
