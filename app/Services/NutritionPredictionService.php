<?php

namespace App\Services;

use Illuminate\Support\Str;
use Rubix\ML\Datasets\Labeled;
use Rubix\ML\Datasets\Unlabeled;
use Rubix\ML\Regressors\RegressionTree;
use RuntimeException;

final class NutritionPredictionService
{
    private const array CATEGORIES = [
        'meat',
        'plant-based-foods',
        'seafood',
        'dairy',
        'eggs',
        'cereals-and-potatoes',
        'legumes',
        'fruits',
        'vegetables',
        'nuts',
        'seeds',
        'oils-and-fats',
        'fish',
        'beverages',
        'prepared-meals',
        'plant-based-foods-and-beverages',
        'animal-based-foods',
        'fermented-foods',
    ];

    private const array TARGETS = [
        'energy' => 'energy_kcal_100g',
        'proteins' => 'proteins_100g',
        'carbohydrates' => 'carbohydrates_100g',
        'fat' => 'fat_100g',
    ];

    private const array NUMERIC_FEATURES = [
        'energy',
        'proteins',
        'carbohydrates',
        'fat',
    ];

    /** @var array<string, RegressionTree> */
    private array $models = [];

    /**
     * @param  array<string, mixed>  $product
     * @return array<string, array{value: float|int|null, estimated: bool}>
     */
    public function complete(array $product): array
    {
        $nutriments = is_array($product['nutriments'] ?? null)
            ? $product['nutriments']
            : [];
        $features = $this->features($product, $nutriments);
        $nutrition = [];

        foreach ([
            'energy' => ['energy-kcal_100g', 'kcal'],
            'proteins' => ['proteins_100g', 'g'],
            'carbohydrates' => ['carbohydrates_100g', 'g'],
            'fat' => ['fat_100g', 'g'],
            'sugars' => ['sugars_100g', 'g'],
            'salt' => ['salt_100g', 'g'],
        ] as $key => [$apiKey, $unit]) {
            $value = $this->number($nutriments[$apiKey] ?? null);
            $estimated = false;

            if ($value === null && isset(self::TARGETS[$key])) {
                $value = $this->predict($key, $features);
                $estimated = $value !== null;
            }

            $nutrition[$key] = [
                'label' => [
                    'energy' => 'Energie',
                    'proteins' => 'Eiwitten',
                    'carbohydrates' => 'Koolhydraten',
                    'fat' => 'Vetten',
                    'sugars' => 'Suikers',
                    'salt' => 'Zout',
                ][$key],
                'value' => $value,
                'unit' => $unit,
                'estimated' => $estimated,
            ];
        }

        return $nutrition;
    }

    /**
     * @param  array<string, mixed>  $product
     * @param  array<string, mixed>  $nutriments
     * @return list<string|int|float>
     */
    private function features(array $product, array $nutriments): array
    {
        $tags = collect($product['categories_tags'] ?? [])
            ->map(fn (mixed $tag): string => Str::after((string) $tag, 'en:'));
        $category = $tags->first(
            fn (string $tag): bool => in_array($tag, self::CATEGORIES, true)
        ) ?? 'unknown';

        return [
            $category,
            $this->number($product['nova_group'] ?? $nutriments['nova-group'] ?? null) ?? 0.0,
            ...array_map(
                fn (string $key): float => $this->number($nutriments[$this->apiKey($key)] ?? null) ?? 0.0,
                self::NUMERIC_FEATURES
            ),
        ];
    }

    /**
     * @param  list<string|int|float>  $features
     */
    private function predict(string $target, array $features): ?float
    {
        $model = $this->models[$target] ??= $this->train($target);
        $prediction = $model->predict(Unlabeled::build([$features]))[0] ?? null;

        return is_numeric($prediction) ? round(max(0.0, (float) $prediction), 1) : null;
    }

    private function train(string $target): RegressionTree
    {
        $path = base_path('data/processed/ingredients.csv');

        if (! is_readable($path)) {
            throw new RuntimeException("Nutrition training data is not readable: $path");
        }

        $handle = fopen($path, 'r');

        if ($handle === false) {
            throw new RuntimeException("Nutrition training data could not be opened: $path");
        }

        $header = fgetcsv($handle, 0, ',', '"', '\\');

        if (! is_array($header)) {
            fclose($handle);
            throw new RuntimeException("Nutrition training data has no header: $path");
        }

        $samples = [];
        $labels = [];
        $labelColumn = self::TARGETS[$target];

        while (($row = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
            if (count($row) !== count($header)) {
                continue;
            }

            $record = array_combine($header, $row);
            $label = $this->number($record[$labelColumn] ?? null);

            if ($label === null) {
                continue;
            }

            $samples[] = [
                (string) ($record['category'] ?: 'unknown'),
                $this->number($record['nova_group']) ?? 0.0,
                ...array_map(
                    fn (string $key): float => $key === $target
                        ? 0.0
                        : ($this->number($record[self::TARGETS[$key]] ?? null) ?? 0.0),
                    self::NUMERIC_FEATURES
                ),
            ];
            $labels[] = $label;
        }

        fclose($handle);

        if ($samples === []) {
            throw new RuntimeException("Nutrition training data has no usable rows for $target");
        }

        $model = new RegressionTree(maxHeight: 10, maxLeafSize: 20);
        $model->train(Labeled::build($samples, $labels));

        return $model;
    }

    private function apiKey(string $key): string
    {
        return match ($key) {
            'energy' => 'energy-kcal_100g',
            'proteins' => 'proteins_100g',
            'carbohydrates' => 'carbohydrates_100g',
            'fat' => 'fat_100g',
        };
    }

    private function number(mixed $value): ?float
    {
        return is_numeric($value) && is_finite((float) $value) && (float) $value >= 0
            ? (float) $value
            : null;
    }
}
