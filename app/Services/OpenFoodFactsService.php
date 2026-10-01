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

    public function __construct()
    {
        $this->baseUrl = config('services.openfoodfacts.url');
        $this->userAgent = 'LeanBatch/1.0 (' . config('services.openfoodfacts.contact_email') . ')';
    }

    public function search(string $query, int $pageSize = 10): array
    {
        try {
            $response = Http::withUserAgent($this->userAgent)
                ->timeout(10)
                ->get($this->baseUrl . '/cgi/search.pl', [
                    'search_terms' => $query,
                    'search_simple' => 1,
                    'action' => 'process',
                    'json' => 1,
                    'page_size' => $pageSize,
                ]);

            $response->throw();

            return $response->json('products', []);
        } catch (ConnectionException | RequestException $e) {
            Log::error('Open Food Facts search failed', [
                'query' => $query,
                'error' => $e->getMessage(),
            ]);

            return [];
        }
    }
}
