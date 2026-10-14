<?php

namespace App\Http\Controllers;

use App\Services\OpenFoodFactsService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response as HttpStatus;

class IngredientController extends Controller
{
    private const int RESULT_LIMIT = 12;
    private const int CACHE_HOURS = 12;

    // Open Food Facts allows 10 search requests per minute
    private const string THROTTLE_KEY = 'off-search';
    private const int THROTTLE_MAX_ATTEMPTS = 10;
    private const int THROTTLE_SECONDS = 60;

    public function index(Request $request, OpenFoodFactsService $openFoodFacts)
    {
        $query = trim($request->string('search')->toString());

        if ($query === '') {
            return $this->render(collect(), $query, 'Zoek een ingrediënt op in het zoekveld');
        }

        $cacheKey = $this->cacheKey($query);
        $products = Cache::get($cacheKey);

        // Only cache misses call the API, so only those are throttled
        if ($products === null) {
            if ($this->isThrottled()) {
                return $this->render(
                    collect(),
                    $query,
                    'Wacht even voordat je opnieuw zoekt',
                    HttpStatus::HTTP_TOO_MANY_REQUESTS
                );
            }

            $products = $this->fetchProducts($openFoodFacts, $query, $cacheKey);
        }

        return $this->render(
            $this->mapProducts($products),
            $query,
            sprintf('Resultaten voor "%s"', $query)
        );
    }

    private function render(Collection $ingredients, string $query, string $heading, int $status = HttpStatus::HTTP_OK): Response
    {
        return response()->view('ingredients', [
            'ingredients' => $ingredients,
            'query' => $query,
            'heading' => $heading,
            'throttled' => $status === HttpStatus::HTTP_TOO_MANY_REQUESTS,
            'cacheHours' => self::CACHE_HOURS,
        ], $status);
    }

    private function cacheKey(string $query): string
    {
        return 'off_search_' . md5(mb_strtolower($query));
    }

    // Registers the hit before the API call and shares one limit across all visitors
    private function isThrottled(): bool
    {
        return !RateLimiter::attempt(
            self::THROTTLE_KEY,
            self::THROTTLE_MAX_ATTEMPTS,
            fn () => true,
            self::THROTTLE_SECONDS
        );
    }

    private function fetchProducts(OpenFoodFactsService $openFoodFacts, string $query, string $cacheKey): array
    {
        $products = $openFoodFacts->search($query, self::RESULT_LIMIT);

        // Don't cache failures or empty results
        if ($products !== []) {
            Cache::put($cacheKey, $products, now()->addHours(self::CACHE_HOURS));
        }

        return $products;
    }

    private function mapProducts(array $products): Collection
    {
        return collect($products)
            ->filter(fn (array $product) => !empty($product['product_name']) && !empty($product['code']))
            ->map(fn (array $product) => $this->mapProduct($product))
            ->values();
    }

    private function mapProduct(array $product): array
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
}
