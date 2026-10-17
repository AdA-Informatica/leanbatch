<?php

namespace App\Http\Controllers\Ingredient;

use App\Http\Controllers\Controller;
use App\Services\NutritionPredictionService;
use App\Services\OpenFoodFactsProductService;
use App\Services\OpenFoodFactsService;
use Illuminate\View\View;

final class IngredientDetailsController extends Controller
{
    public function __construct(
        private readonly OpenFoodFactsProductService $openFoodFactsProductService,
        private readonly NutritionPredictionService $nutritionPredictionService,
        private readonly OpenFoodFactsService $openFoodFactsService,
    ) {}

    public function __invoke(string $id): View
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

        return view('ingredients.show', [
            'product' => $product,
            'nutrition' => $nutrition,
            'alternative' => $alternative,
        ]);
    }
}
