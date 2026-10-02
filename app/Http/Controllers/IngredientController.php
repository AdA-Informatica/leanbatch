<?php

namespace App\Http\Controllers;

use App\Services\OpenFoodFactsService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class IngredientController extends Controller
{
    public function index(Request $request, OpenFoodFactsService $openFoodFacts)
    {
        $query = trim($request->string('search')->toString());

        $ingredients = $query === ''
            ? $this->ingredients()
            : $this->searchIngredients($openFoodFacts, $query);

        return view('ingredients', [
            'ingredients' => $ingredients,
            'query' => $query,
            'heading' => $query === ''
                ? 'Alle ingrediënten'
                : sprintf('Resultaten voor "%s"', $query),
        ]);
    }

    private function searchIngredients(OpenFoodFactsService $openFoodFacts, string $query): Collection
    {
        $cacheKey = 'off_search_' . md5(mb_strtolower($query));

        $products = Cache::get($cacheKey);

        if ($products === null) {
            $products = $openFoodFacts->search($query, 12);

            // don't cache failures/empty results
            if ($products !== []) {
                Cache::put($cacheKey, $products, now()->addHours(12));
            }
        }

        return collect($products)
            ->filter(fn (array $product) => !empty($product['product_name']))
            ->map(fn (array $product) => $this->mapProduct($product))
            ->values();
    }

    private function mapProduct(array $product): array
    {
        $nutriments = $product['nutriments'] ?? [];
        $category = trim(explode(',', $product['categories'] ?? '')[0]);

        return [
            'name' => $product['product_name'],
            'category' => $category !== '' ? $category : null,
            'kcal' => round($nutriments['energy-kcal_100g'] ?? 0),
            'protein' => round($nutriments['proteins_100g'] ?? 0, 1),
            'carbs' => round($nutriments['carbohydrates_100g'] ?? 0, 1),
            'fat' => round($nutriments['fat_100g'] ?? 0, 1),
            'image' => $product['image_front_small_url'] ?? null,
        ];
    }

    private function ingredients(): Collection
    {
        return collect([
            ['name' => 'Kipfilet', 'category' => 'Vlees', 'kcal' => 110, 'protein' => 23, 'carbs' => 0, 'fat' => 2, 'image' => null],
            ['name' => 'Havermout', 'category' => 'Granen', 'kcal' => 372, 'protein' => 13, 'carbs' => 60, 'fat' => 7, 'image' => null],
            ['name' => 'Broccoli', 'category' => 'Groente', 'kcal' => 34, 'protein' => 3, 'carbs' => 7, 'fat' => 0.4, 'image' => null],
            ['name' => 'Griekse yoghurt', 'category' => 'Zuivel', 'kcal' => 97, 'protein' => 9, 'carbs' => 4, 'fat' => 5, 'image' => null],
        ]);
    }
}
