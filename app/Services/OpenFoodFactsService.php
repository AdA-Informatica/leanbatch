<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class OpenFoodFactsService
{
    private string $baseUrl;
    private string $userAgent;

    private const int SEARCH_DELAY_SECONDS = 3;
    private const int MAX_CATEGORY_LOOKUPS = 3;
    private const int CACHE_TTL_SECONDS = 86400;

    public function __construct()
    {
        $this->baseUrl = config(
            'services.openfoodfacts.search_url',
            'https://search.openfoodfacts.org'
        );

        $this->userAgent = 'LeanBatch/1.0 (' .
            config('services.openfoodfacts.contact_email') .
            ')';
    }

    public function search(string $query, int $pageSize = 1, array $filters = []): array
    {
        sleep(self::SEARCH_DELAY_SECONDS);

        try {
            $searchQuery = $query . ' AND countries_tags:"en:netherlands"';

            if (!empty($filters['brand'])) {
                $searchQuery .= ' AND brands:"' . $this->escapeSearchValue($filters['brand']) . '"';
            }

            if (!empty($filters['nova_group'])) {
                $searchQuery .= ' AND nova_group:' . (int) $filters['nova_group'];
            }

            $response = Http::withUserAgent($this->userAgent)
                ->connectTimeout(self::SEARCH_DELAY_SECONDS)
                ->retry(2, 500)
                ->get($this->baseUrl . '/search', [
                    'q' => $searchQuery,
                    'langs' => 'nl,en',
                    'page_size' => !empty($filters['has_image'])
                        ? max($pageSize * 8, 100)
                        : $pageSize,
                    'fields' => 'code,product_name,brands,categories,nova_group,nutriments,image_front_small_url',
                ]);

            $response->throw();

            $hits = $response->json('hits', []);

            if (!empty($filters['has_image'])) {
                $hits = array_values(array_filter(
                    $hits,
                    fn(array $product): bool => !empty($product['image_front_small_url'])
                ));
            }

            return array_slice($hits, 0, $pageSize);
        } catch (ConnectionException | RequestException $e) {
            Log::error('Open Food Facts search failed', [
                'query' => $query,
                'error' => $e->getMessage(),
            ]);

            return [];
        }
    }

    private function escapeSearchValue(string $value): string
    {
        return str_replace(['\\', '"'], ['\\\\', '\\"'], $value);
    }

    /**
     * Zoek een product op basis van de exacte barcode.
     *
     * Mogelijke statussen:
     * found, not_found, not_in_netherlands, api_error.
     */
    public function findByBarcode(string $barcode): array
    {
        try {
            $response = Http::withUserAgent($this->userAgent)
                ->connectTimeout(5)
                ->timeout(12)
                ->retry(2, 500)
                ->get(
                    'https://world.openfoodfacts.org/api/v2/product/'
                        . urlencode($barcode)
                        . '.json'
                );

            if (!$response->successful()) {
                Log::warning('Open Food Facts returned an error', [
                    'barcode' => $barcode,
                    'http_status' => $response->status(),
                ]);

                return [
                    'status' => 'api_error',
                    'product' => null,
                ];
            }

            $data = $response->json();

            if (
                ($data['status'] ?? 0) != 1 ||
                empty($data['product'])
            ) {
                return [
                    'status' => 'not_found',
                    'product' => null,
                ];
            }

            $product = $data['product'];
            $countries = $product['countries_tags'] ?? [];

            // Controleer Nederland alleen als er landen geregistreerd zijn.
            if (
                !empty($countries) &&
                !in_array('en:netherlands', $countries, true)
            ) {
                return [
                    'status' => 'not_in_netherlands',
                    'product' => $product,
                ];
            }

            return [
                'status' => 'found',
                'product' => $product,
            ];
        } catch (ConnectionException | RequestException $e) {
            Log::error('Open Food Facts barcode lookup failed', [
                'barcode' => $barcode,
                'error' => $e->getMessage(),
            ]);

            return [
                'status' => 'api_error',
                'product' => null,
            ];
        } catch (\Throwable $e) {
            Log::error('Unexpected barcode lookup error', [
                'barcode' => $barcode,
                'error' => $e->getMessage(),
            ]);

            return [
                'status' => 'api_error',
                'product' => null,
            ];
        }
    }

    /**
     * Zoek een vergelijkbaar product met minder calorieën.
     *
     * Geeft het beste gevonden alternatief terug, of null.
     */
    public function findLowerCalorieAlternative(array $product): ?array
    {
        $barcode = $product['code'] ?? '';
        $categories = $product['categories_tags'] ?? [];
        $originalCalories = $this->getCaloriesPer100g($product);

        if ($originalCalories === null || empty($categories)) {
            return null;
        }

        $lookupCategories = array_slice(
            array_reverse($categories),
            0,
            self::MAX_CATEGORY_LOOKUPS
        );

        foreach ($lookupCategories as $category) {
            $hits = $this->searchCategory($category);

            if ($hits === null) {
                continue;
            }

            $best = null;

            foreach ($hits as $candidate) {
                if (empty($candidate['code']) || $candidate['code'] === $barcode) {
                    continue;
                }

                if (!in_array('en:netherlands', $candidate['countries_tags'] ?? [], true)) {
                    continue;
                }

                $calories = $this->getCaloriesPer100g($candidate);

                if ($calories === null || $calories <= 0 || $calories >= $originalCalories) {
                    continue;
                }

                if ($best === null || $calories < $best['calories_per_100g']) {
                    $candidate['calories_per_100g'] = $calories;
                    $candidate['calories_saved'] = round($originalCalories - $calories, 1);
                    $best = $candidate;
                }
            }

            if ($best !== null) {
                return $best;
            }
        }

        return null;
    }

    private function searchCategory(string $category): ?array
    {
        try {
            return Cache::remember(
                'off:search:' . md5($category),
                self::CACHE_TTL_SECONDS,
                function () use ($category): array {
                    $response = Http::withUserAgent($this->userAgent)
                        ->connectTimeout(5)
                        ->timeout(12)
                        ->retry(2, 500)
                        ->get($this->baseUrl . '/search', [
                            'q' => 'categories_tags:"' . $category . '" AND countries_tags:"en:netherlands"',
                            'langs' => 'nl,en',
                            'page_size' => 50,
                            'fields' => 'code,product_name,brands,categories_tags,countries_tags,nutriments,image_front_small_url',
                        ]);

                    $response->throw();

                    return $response->json('hits', []);
                }
            );
        } catch (Throwable $e) {
            Log::warning('Open Food Facts alternative search failed', [
                'category' => $category,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    private function getCaloriesPer100g(array $product): ?float
    {
        $nutriments = $product['nutriments'] ?? [];

        if (
            isset($nutriments['energy-kcal_100g']) &&
            is_numeric($nutriments['energy-kcal_100g'])
        ) {
            return (float) $nutriments['energy-kcal_100g'];
        }

        if (
            isset($nutriments['energy_100g']) &&
            is_numeric($nutriments['energy_100g'])
        ) {
            return (float) $nutriments['energy_100g'] / 4.184;
        }

        return null;
    }
}
