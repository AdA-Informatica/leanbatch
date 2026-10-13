<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenFoodFactsService
{
    private string $baseUrl;

    private string $userAgent;

    private const int SEARCH_DELAY_SECONDS = 3;

    public function __construct()
    {
        $this->baseUrl = config('services.openfoodfacts.search_url', 'https://search.openfoodfacts.org');
        $this->userAgent = 'LeanBatch/1.0 (' . config('services.openfoodfacts.contact_email') . ')';
    }

    public function search(string $query, int $pageSize = 1): array
    {
        sleep(self::SEARCH_DELAY_SECONDS);

        try {
            $response = Http::withUserAgent($this->userAgent)
                ->connectTimeout(self::SEARCH_DELAY_SECONDS)
                ->retry(2, 500)
                ->get($this->baseUrl . '/search', [
                    'q' => $query . ' AND countries_tags:"en:netherlands"',
                    'langs' => 'nl,en',
                    'page_size' => $pageSize,
                    'fields' => 'code,product_name,brands,categories,nova_group,nutriments,image_front_small_url',
                ]);

            $response->throw();

            return $response->json('hits', []);
        } catch (ConnectionException | RequestException $e) {
            Log::error('Open Food Facts search failed', [
                'query' => $query,
                'error' => $e->getMessage(),
            ]);

            return [];
        }
    }
}
