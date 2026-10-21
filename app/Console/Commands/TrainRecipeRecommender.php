<?php

namespace App\Console\Commands;

use App\Services\RecommendationService;
use Illuminate\Console\Command;
use JsonException;

final class TrainRecipeRecommender extends Command
{
    // run php artisan recommender:train als je de error krijgt dat het model nog niet getraind is!
    protected $signature = 'recommender:train';

    protected $description = 'Train het recepten-model op alle recepten in de database';

    /**
     * @throws JsonException
     */
    public function handle(RecommendationService $recommendationService): int
    {
        $count = $recommendationService->train();

        if ($count === 0) {
            $this->components->error('Geen recepten gevonden.');

            return self::FAILURE;
        }

        $this->components->info("Model getraind op $count recepten.");

        return self::SUCCESS;
    }
}
