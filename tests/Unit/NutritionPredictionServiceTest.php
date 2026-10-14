<?php

namespace Tests\Unit;

use App\Services\NutritionPredictionService;
use Tests\TestCase;

class NutritionPredictionServiceTest extends TestCase
{
    public function test_it_predicts_missing_macro_values_without_overwriting_known_values(): void
    {
        $nutrition = app(NutritionPredictionService::class)->complete([
            'categories_tags' => ['en:fruits'],
            'nova_group' => 1,
            'nutriments' => [
                'proteins_100g' => 1.0,
                'fat_100g' => 0.2,
                'carbohydrates_100g' => 10.0,
            ],
        ]);

        $this->assertTrue($nutrition['energy']['estimated']);
        $this->assertNotNull($nutrition['energy']['value']);
        $this->assertFalse($nutrition['proteins']['estimated']);
        $this->assertSame(1.0, $nutrition['proteins']['value']);
    }
}
