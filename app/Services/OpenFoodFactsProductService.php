<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

final class OpenFoodFactsProductService
{
    private const string BASE_URL = 'https://world.openfoodfacts.org/api/v3/product/';

    private const array FIELDS = [
        'code',
        'product_name',
        'brands',
        'image_front_url',
        'categories_tags',
        'nova_group',
        'nutriments',
        'ingredients_text',
        'quantity',
    ];

    private string $userAgent;

    public function __construct()
    {
        $this->userAgent = sprintf(
            'LeanBatch/1.0 (%s)',
            config('services.openfoodfacts.contact_email')
        );
    }

    public function findByProductCode(string $productCode): Collection
    {
        if (! preg_match('/^\d{8,14}$/', $productCode)) {
            return collect();
        }

        try {
            $response = Http::withUserAgent($this->userAgent)
                ->connectTimeout(5)
                ->timeout(12)
                ->retry(2, 500)
                ->get(
                    self::BASE_URL.$productCode,
                    ['fields' => implode(',', self::FIELDS)]
                );

            $response->throw();

            $data = $response->json();

            return collect($data['product'] ?? []);

        } catch (ConnectionException|RequestException $e) {
            Log::warning('Open Food Facts request failed', [
                'product_code' => $productCode,
                'exception' => $e::class,
            ]);

            return collect();
        }
    }
}
