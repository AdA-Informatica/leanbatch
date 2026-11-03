<?php

namespace App\Mapper;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

final class IngredientMapper
{
    public function mapMany(array $products): Collection
    {
        return collect($products)
            ->filter(fn(array $product) => !empty($product['product_name']) && !empty($product['code']))
            ->map(fn(array $product) => $this->map($product))
            ->values();
    }

    public function map(array $product): array
    {
        $nutriments = $product['nutriments'] ?? [];

        return [
            'code' => $product['code'],
            'name' => $product['product_name'],
            'brand' => $this->brand($product),
            'category' => $this->firstCategory($product),
            'nova' => round($product['nova_group'] ?? $nutriments['nova-group'] ?? 0),
            'kcal' => round($nutriments['energy-kcal_100g'] ?? 0),
            'protein' => round($nutriments['proteins_100g'] ?? 0, 1),
            'carbs' => round($nutriments['carbohydrates_100g'] ?? 0, 1),
            'fat' => round($nutriments['fat_100g'] ?? 0, 1),
            'image' => $product['image_front_small_url'] ?? null,
            'nutriscore' => strtolower((string) ($product['nutriscore_grade'] ?? '')) ?: null,
            'labels' => $product['labels_tags'] ?? [],
            'analysis' => $product['ingredients_analysis_tags'] ?? [],
        ];
    }

    public function mapForHistory(array $product): array
    {
        $nutriments = $product['nutriments'] ?? [];

        return [
            'name' => $product['product_name'] ?? 'Onbekend product',
            'brand' => $this->brand($product),
            'image' => $product['image_front_small_url'] ?? null,
            'serving_size' => $product['serving_size'] ?? null,
            'protein_per_100g' => $nutriments['proteins_100g'] ?? null,
            'protein_per_serving' => $nutriments['proteins_serving'] ?? null,
            'calories_per_100g' => $this->calories($nutriments),
        ];
    }

    public function mapAlternative(array $alternative): array
    {
        return [
            'name' => $alternative['product_name'] ?? 'Onbekend product',
            'brand' => $this->brand($alternative),
            'barcode' => $alternative['code'] ?? null,
            'image' => $alternative['image_front_small_url'] ?? null,
            'calories_per_100g' => $alternative['calories_per_100g'] ?? null,
            'calories_saved' => $alternative['calories_saved'] ?? null,
        ];
    }

    private function brand(array $product): ?string
    {
        $brand = implode(', ', Arr::wrap($product['brands'] ?? []));

        return $brand !== '' ? $brand : null;
    }

    private function firstCategory(array $product): ?string
    {
        $categories = Arr::wrap($product['categories'] ?? []);
        $category = trim(explode(',', $categories[0] ?? '')[0]);

        return $category !== '' ? $category : null;
    }

    private function calories(array $nutriments): ?float
    {
        if (is_numeric($nutriments['energy-kcal_100g'] ?? null)) {
            return (float) $nutriments['energy-kcal_100g'];
        }

        if (is_numeric($nutriments['energy_100g'] ?? null)) {
            return (float) $nutriments['energy_100g'] / 4.184;
        }

        return null;
    }
}
