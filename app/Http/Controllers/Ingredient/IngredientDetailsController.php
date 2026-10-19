<?php

namespace App\Http\Controllers\Ingredient;

use App\Http\Controllers\Controller;
use App\Mapper\IngredientMapper;
use App\Models\ScanHistory;
use App\Services\NutritionPredictionService;
use App\Services\OpenFoodFactsProductService;
use App\Services\OpenFoodFactsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class IngredientDetailsController extends Controller
{
    private const int DUPLICATE_SCAN_MINUTES = 1;

    public function __construct(
        private readonly OpenFoodFactsProductService $openFoodFactsProductService,
        private readonly OpenFoodFactsService $openFoodFacts,
        private readonly NutritionPredictionService $nutritionPredictionService,
        private readonly OpenFoodFactsService $openFoodFactsService,
        private readonly IngredientMapper $ingredientMapper,
    ) {}

    public function __invoke(Request $request, string $id): View
    {

        $product = $this->openFoodFactsProductService
            ->findByProductCode($id);


        if ($product->isEmpty()) {
            return view('ingredients.show', [
                'product' => null,
                'nutrition' => [],
                'alternative' => null,
            ]);
        }


        $nutrition = $this->nutritionPredictionService->complete(
            $product->all()
        );


        $alternative = $this->openFoodFactsService
            ->findLowerCalorieAlternative($product->all());
        if ($request->boolean('scan')) {
            $this->storeScan($id, $product->all());
        }

        $nutrition = $this->nutritionPredictionService->complete($product->all());

        return view('ingredients.show', [
            'product' => $product,
            'nutrition' => $nutrition,
            'alternative' => $alternative,
        ]);
    }

    private function storeScan(string $barcode, array $product): void
    {
        $accountId = (string) auth()->id();

        $recentlyScanned = ScanHistory::where('account_id', $accountId)
            ->where('barcode', $barcode)
            ->where('created_at', '>=', now()->subMinutes(self::DUPLICATE_SCAN_MINUTES))
            ->exists();

        if ($recentlyScanned) {
            return;
        }

        $alternative = $this->openFoodFacts->findLowerCalorieAlternative($product);

        ScanHistory::create([
            'account_id' => $accountId,
            'barcode' => $barcode,
            ...$this->ingredientMapper->mapForHistory($product),
            'alternative' => $alternative !== null
                ? $this->ingredientMapper->mapAlternative($alternative)
                : null,
        ]);
    }
}
