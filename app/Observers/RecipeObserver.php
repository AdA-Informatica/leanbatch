<?php

namespace App\Observers;

use App\Jobs\TrainRecommender;
use App\Models\Recipe;

final class RecipeObserver
{
    public function saved(Recipe $recipe): void
    {
        if ($recipe->wasRecentlyCreated || $recipe->wasChanged(['ingredients', 'tags'])) {
            TrainRecommender::dispatchAfterResponse();
        }
    }

    public function deleted(): void
    {
        TrainRecommender::dispatchAfterResponse();
    }
}
