<?php

namespace App\Http\Controllers;

use App\Mapper\IngredientMapper;
use App\Services\OpenFoodFactsService;
use App\Services\PrepScoreService;
use App\Services\Recommendation\IngredientTagModelService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response as HttpStatus;

class IngredientController extends Controller
{
    private const int FETCH_LIMIT = 36;
    private const int RESULT_LIMIT = 12;
    private const int CACHE_HOURS = 12;
    private const string THROTTLE_KEY = 'off-search';
    private const int THROTTLE_MAX_ATTEMPTS = 10;
    private const int THROTTLE_SECONDS = 60;

    public function index(
        Request $request,
        OpenFoodFactsService $openFoodFacts,
        IngredientMapper $mapper,
        PrepScoreService $prepScore,
        IngredientTagModelService $tagModel
    ) {
        $query = trim($request->string('search')->toString());
        $novaGroup = $request->integer('nova_group');
        $filters = [
            'brand' => trim($request->string('brand')->toString()),
            'nova_group' => in_array($novaGroup, [1, 2, 3, 4], true) ? $novaGroup : null,
            'has_image' => $request->boolean('has_image'),
        ];

        if ($query === '') {
            return $this->render(
                collect(),
                $query,
                'Zoek een ingrediënt op in het zoekveld',
                HttpStatus::HTTP_OK,
                $filters
            );
        }

        $cacheKey = $this->cacheKey($query, $filters);
        $products = Cache::get($cacheKey);

        if ($products === null) {
            if ($this->isThrottled()) {
                return $this->render(
                    collect(),
                    $query,
                    'Wacht even voordat je opnieuw zoekt',
                    HttpStatus::HTTP_TOO_MANY_REQUESTS,
                    $filters
                );
            }

            $products = $this->fetchProducts($openFoodFacts, $query, $filters, $cacheKey);
        }

        $account = auth()->user();

        // Trainen bij elke zoekopdracht
        $tagModel->ensureTrained();

        $ingredients = $prepScore
            ->rank(
                $mapper->mapMany($products),
                $query,
                (string) $account->getKey(),
                $account->taste_profile ?? null,
            )
            ->take(self::RESULT_LIMIT);

        //dd($ingredients->first());

        return $this->render(
            $ingredients,
            $query,
            sprintf('Resultaten voor "%s"', $query),
            HttpStatus::HTTP_OK,
            $filters
        );
    }

    private function render(
        Collection $ingredients,
        string $query,
        string $heading,
        int $status = HttpStatus::HTTP_OK,
        array $filters = []
    ): Response
    {
        return response()->view('ingredients', [
            'ingredients' => $ingredients,
            'query' => $query,
            'heading' => $heading,
            'filters' => $filters,
            'throttled' => $status === HttpStatus::HTTP_TOO_MANY_REQUESTS,
            'cacheHours' => self::CACHE_HOURS,
        ], $status);
    }

    private function cacheKey(string $query, array $filters): string
    {
        return 'off_search_' . md5(mb_strtolower($query) . '|' . serialize($filters));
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

    private function fetchProducts(
        OpenFoodFactsService $openFoodFacts,
        string $query,
        array $filters,
        string $cacheKey
    ): array
    {
        $products = $openFoodFacts->search($query, self::FETCH_LIMIT, $filters);

        if ($products !== []) {
            Cache::put($cacheKey, $products, now()->addHours(self::CACHE_HOURS));
        }

        return $products;
    }
}
