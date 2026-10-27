<?php

namespace App\Console\Commands;

use App\Services\Recommendation\IngredientTagModelService;
use Illuminate\Console\Command;
use RuntimeException;

final class TrainIngredientTagModel extends Command
{
    protected $signature = 'recommender:train-tags {--evaluate : Toon hit@3 van model en baseline op een testset}';

    protected $description = 'Train het model dat uit productkenmerken receptttags voorspelt';

    public function handle(IngredientTagModelService $service): int
    {
        try {
            if ($this->option('evaluate')) {
                $this->table(['Maat', 'Waarde'], collect($service->evaluate())
                    ->map(fn (mixed $v, string $k): array => [$k, is_array($v) ? implode(', ', $v) : $v])
                    ->values()
                    ->all());

                return self::SUCCESS;
            }

            $stats = $service->train();
        } catch (RuntimeException $e) {
            $this->components->error($e->getMessage());

            return self::FAILURE;
        }

        $this->components->info("Tag-model getraind op {$stats['samples']} rijen, {$stats['tags']} tags, {$stats['words']} naamwoorden.");

        return self::SUCCESS;
    }
}
