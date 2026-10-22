<?php

namespace App\Jobs;

use App\Models\Account;
use App\Services\RecommendationService;
use Illuminate\Foundation\Bus\Dispatchable;
use JsonException;

final class TrainRecommender
{
    use Dispatchable;

    /**
     * @throws JsonException
     */
    public function handle(RecommendationService $recommendations): void
    {
        if ($recommendations->train() === 0) {
            return;
        }

        // Nieuwe of verwijderde recepten beïnvloeden ook de aanbevelingen van anderen.
        foreach (Account::all() as $account) {
            $recommendations->refresh((string) $account->getKey(), $account->taste_profile ?? null);
        }
    }
}
