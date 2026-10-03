<?php

namespace App\Http\Controllers;

use App\Services\OpenFoodFactsService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;

class IngredientController extends Controller
{
    public function index(Request $request, OpenFoodFactsService $openFoodFacts)
    {
        $query = trim($request->string('search')->toString());

        if ($query === '') {
            return view('ingredients', [
                'ingredients' => collect(),
                'query' => $query,
                'heading' => 'Zoek een ingrediënt op in het zoekveld',
            ]);
        }

        $throttleKey = 'search:' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 1)) {
            return response()->view('ingredients', [
                'ingredients' => collect(),
                'query' => $query,
                'heading' => 'Wacht even voordat je opnieuw zoekt',
            ], 429);
        }

        $ingredients = $this->searchIngredients($openFoodFacts, $query);

        RateLimiter::hit($throttleKey, 3);

        return view('ingredients', [
            'ingredients' => $ingredients,
            'query' => $query,
            'heading' => sprintf('Resultaten voor "%s"', $query),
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
            'brand' => $product['brands'],
            'category' => $category !== '' ? $category : null,
            'nova' => round($nutriments['nova-group'] ?? 0),
            'kcal' => round($nutriments['energy-kcal_100g'] ?? 0),
            'protein' => round($nutriments['proteins_100g'] ?? 0, 1),
            'carbs' => round($nutriments['carbohydrates_100g'] ?? 0, 1),
            'fat' => round($nutriments['fat_100g'] ?? 0, 1),
            'image' => $product['image_front_small_url'] ?? null,
        ];
    }
}
