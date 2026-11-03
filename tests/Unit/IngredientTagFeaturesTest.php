<?php

namespace Tests\Unit;

use App\Services\Recommendation\IngredientTagFeatures;
use PHPUnit\Framework\TestCase;

class IngredientTagFeaturesTest extends TestCase
{
    public function test_tokens_are_lowercase_unique_and_at_least_three_letters(): void
    {
        $this->assertSame(['gegrilde', 'groenten'], IngredientTagFeatures::tokens('Gegrilde groenten, GROENTEN 5g'));
    }

    public function test_vocabulary_keeps_only_words_seen_at_least_twice(): void
    {
        $this->assertSame(['pasta'], IngredientTagFeatures::vocabulary(['Penne pasta', 'Spaghetti pasta', 'Tomaat']));
    }

    public function test_row_has_macros_then_one_flag_per_word(): void
    {
        $row = (new IngredientTagFeatures(['pasta', 'tomaat']))
            ->row(['name' => 'Penne pasta', 'kcal' => 100, 'protein' => 1, 'carbs' => 2, 'fat' => 3]);

        $this->assertSame([100.0, 1.0, 2.0, 3.0, 1.0, 0.0], $row);
    }
}
