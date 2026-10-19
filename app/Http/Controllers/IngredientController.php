<?php

namespace App\Http\Controllers;

use App\Mapper\IngredientMapper;
use App\Services\OpenFoodFactsService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response as HttpStatus;

class IngredientController extends Controller
{
    private const int RESULT_LIMIT = 12;
    private const int CACHE_HOURS = 12;
    private const string THROTTLE_KEY = 'off-search';
    private const int THROTTLE_MAX_ATTEMPTS = 10;
    private const int THROTTLE_SECONDS = 60;

    public function index(
        Request $request,
        OpenFoodFactsService $openFoodFacts,
        IngredientMapper $mapper
    ) {
        $query = trim($request->string('search')->toString());

        if ($query === '') {
            return $this->render(collect(), $query, 'Zoek een ingrediënt op in het zoekveld');
        }

        $cacheKey = $this->cacheKey($query);
        $products = Cache::get($cacheKey);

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
            $mapper->mapMany($products),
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

    private function isThrottled(): bool
    {
        return !RateLimiter::attempt(
            self::THROTTLE_KEY,
            self::THROTTLE_MAX_ATTEMPTS,
            fn() => true,
            self::THROTTLE_SECONDS
        );
    }

    private function fetchProducts(OpenFoodFactsService $openFoodFacts, string $query, string $cacheKey): array
    {
        $products = $openFoodFacts->search($query, self::RESULT_LIMIT);

        if ($products !== []) {
            Cache::put($cacheKey, $products, now()->addHours(self::CACHE_HOURS));
        }

        return $products;
    }
}
