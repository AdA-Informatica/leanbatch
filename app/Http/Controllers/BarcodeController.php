<?php

namespace App\Http\Controllers;

use App\Models\ScanHistory;
use App\Services\OpenFoodFactsService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class BarcodeController extends Controller
{
    public function __invoke(
        Request $request,
        OpenFoodFactsService $openFoodFacts
    ): JsonResponse {
        $validated = $request->validate([
            'barcode' => ['required', 'regex:/^\d{8,14}$/'],
        ]);

        $result = $openFoodFacts->findByBarcode(
            $validated['barcode']
        );

        if ($result['status'] === 'not_found') {
            return response()->json([
                'message' => 'Product niet gevonden in Open Food Facts.',
                'error_code' => 'PRODUCT_NOT_FOUND',
            ], 404);
        }

        if ($result['status'] === 'not_in_netherlands') {
            return response()->json([
                'message' => 'Nederland staat niet bij de geregistreerde verkooplanden.',
                'error_code' => 'NOT_REGISTERED_IN_NETHERLANDS',
            ], 422);
        }

        if ($result['status'] === 'api_error') {
            return response()->json([
                'message' => 'Open Food Facts kon niet worden bereikt.',
                'error_code' => 'OPEN_FOOD_FACTS_UNAVAILABLE',
            ], 502);
        }

        $product = $result['product'];
        $nutriments = $product['nutriments'] ?? [];

        $caloriesPer100g = $this->getCaloriesPer100g($nutriments);

        $alternative = $openFoodFacts->findLowerCalorieAlternative(
            $product
        );

        $alternativeData = null;

        if ($alternative !== null) {
            $alternativeData = [
                'name' => $alternative['product_name'] ?? 'Onbekend product',
                'brand' => $alternative['brands'] ?? null,
                'barcode' => $alternative['code'] ?? null,
                'image' => $alternative['image_front_small_url'] ?? null,
                'calories_per_100g' => $alternative['calories_per_100g'],
                'calories_saved' => $alternative['calories_saved'],
            ];
        }

        // Sla de scan op voor de ingelogde gebruiker.
        if (auth()->check()) {
            ScanHistory::create([
                'account_id' => (string) auth()->id(),
                'barcode' => $product['code'] ?? $validated['barcode'],
                'name' => $product['product_name'] ?? 'Onbekend product',
                'brand' => $product['brands'] ?? null,
                'image' => $product['image_front_small_url'] ?? null,
                'protein_per_100g' => $nutriments['proteins_100g'] ?? null,
                'protein_per_serving' => $nutriments['proteins_serving'] ?? null,
                'calories_per_100g' => $caloriesPer100g,
                'serving_size' => $product['serving_size'] ?? null,
                'alternative' => $alternativeData,
            ]);
        }

        return response()->json([
            'barcode' => $product['code'] ?? $validated['barcode'],
            'name' => $product['product_name'] ?? 'Onbekend product',
            'brand' => $product['brands'] ?? null,
            'image' => $product['image_front_small_url'] ?? null,
            'serving_size' => $product['serving_size'] ?? null,
            'protein_per_100g' => $nutriments['proteins_100g'] ?? null,
            'protein_per_serving' => $nutriments['proteins_serving'] ?? null,
            'calories_per_100g' => $caloriesPer100g,
            'alternative' => $alternativeData,
        ]);
    }

    private function getCaloriesPer100g(array $nutriments): ?float
    {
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
