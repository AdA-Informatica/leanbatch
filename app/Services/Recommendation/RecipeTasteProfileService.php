<?php

namespace App\Services\Recommendation;

final class RecipeTasteProfileService
{
    private const array DIETS = ['vegan', 'vegetarisch', 'vis', 'vlees'];

    public function resolve(
        array $recipes,
        array $own,
        array $vocabulary,
        ?array $tasteProfile,
    ): array {
        [$diet, $profileFeatures] = $this->tasteProfile($tasteProfile);
        $profileIndexes = [];

        $ownWithFeatures = array_filter(
            $own,
            fn (int $i): bool => $recipes[$i]['features'] !== []
        );

        if ($ownWithFeatures !== []) {
            $counts = [];

            foreach ($own as $i) {
                foreach ($recipes[$i]['features'] as $index) {
                    $counts[$index] = ($counts[$index] ?? 0) + 1;
                }
            }

            foreach ($counts as $index => $count) {
                if ($count * 2 >= count($own)) {
                    $profileIndexes[] = $index;
                }
            }
        } else {
            foreach ($profileFeatures as $feature) {
                if (isset($vocabulary[$feature])) {
                    $profileIndexes[] = $vocabulary[$feature];
                }
            }
        }

        return [$diet, $profileIndexes];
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

        foreach (
            is_array($tasteProfile['preferences'] ?? null)
                ? $tasteProfile['preferences']
                : [] as $preference
        ) {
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
        return is_scalar($value)
            ? mb_strtolower(trim((string) $value))
            : '';
    }
}
