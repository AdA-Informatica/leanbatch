<?php

namespace App\Services\Recommendation;

use Illuminate\Support\Str;

final class IngredientTagFeatures
{
    /** @param list<string> $words */
    public function __construct(private readonly array $words = []) {}

    /** @return list<string> */
    public static function tokens(string $name): array
    {
        $parts = preg_split('/[^\p{L}]+/u', Str::lower($name), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return array_values(array_unique(
            array_filter($parts, fn (string $word): bool => mb_strlen($word) >= 3)
        ));
    }

    /** @return list<string> */
    public static function vocabulary(array $names, int $minCount = 2, int $limit = 150): array
    {
        $counts = [];

        foreach ($names as $name) {
            foreach (self::tokens((string) $name) as $word) {
                $counts[$word] = ($counts[$word] ?? 0) + 1;
            }
        }

        $counts = array_filter($counts, fn (int $count): bool => $count >= $minCount);
        arsort($counts);

        return array_map('strval', array_slice(array_keys($counts), 0, $limit));
    }

    /** @return list<float> */
    public function row(array $ingredient): array
    {
        $present = array_flip(self::tokens((string) ($ingredient['name'] ?? '')));

        $row = [
            (float) ($ingredient['kcal'] ?? 0),
            (float) ($ingredient['protein'] ?? 0),
            (float) ($ingredient['carbs'] ?? 0),
            (float) ($ingredient['fat'] ?? 0),
        ];

        foreach ($this->words as $word) {
            $row[] = isset($present[$word]) ? 1.0 : 0.0;
        }

        return $row;
    }
}
