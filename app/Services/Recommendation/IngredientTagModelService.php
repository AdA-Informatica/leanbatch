<?php

namespace App\Services\Recommendation;

use App\Models\Recipe;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;
use Rubix\ML\Classifiers\ClassificationTree;
use Rubix\ML\Classifiers\RandomForest;
use Rubix\ML\Datasets\Labeled;
use Rubix\ML\Datasets\Unlabeled;
use Rubix\ML\PersistentModel;
use Rubix\ML\Persisters\Filesystem;
use Throwable;

final class IngredientTagModelService
{
    private const array DIETS = ['vegan', 'vegetarisch', 'vis', 'vlees'];
    private const int MIN_TAG_ROWS = 5;
    private const int MIN_SAMPLES = 20;

    private bool $attempted = false;
    private ?array $loaded = null;

    /** @return array{samples: int, tags: int, words: int} */
    public function train(): array
    {
        $fit = $this->fit($this->recipes());

        if ($fit === null) {
            throw new RuntimeException('Te weinig recepten met ingrediënten en tags om te trainen.');
        }

        File::ensureDirectoryExists(dirname($this->modelPath()));

        (new PersistentModel($fit['estimator'], new Filesystem($this->modelPath())))->save();

        file_put_contents(
            $this->metaPath(),
            json_encode(['words' => $fit['words'], 'tags' => $fit['tags']], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR)
        );

        $this->attempted = false;
        $this->loaded = null;

        return ['samples' => $fit['samples'], 'tags' => count($fit['tags']), 'words' => count($fit['words'])];
    }

    /**
     * Train op 80% van de recepten, test op de overige 20% (split per recept,
     * zodat hetzelfde recept nooit in beide sets zit).
     * Hit@3: zit minstens één echte receptttag in de top 3 voorspelde tags?
     */
    public function evaluate(): array
    {
        $recipes = $this->recipes();

        mt_srand(42);
        shuffle($recipes);

        $cut = (int) floor(count($recipes) * 0.8);
        $train = array_slice($recipes, 0, $cut);
        $test = array_slice($recipes, $cut);

        $fit = $this->fit($train);

        if ($fit === null || $test === []) {
            throw new RuntimeException('Te weinig data om te evalueren.');
        }

        $known = array_flip($fit['tags']);
        $counts = [];

        foreach ($train as $recipe) {
            foreach ($recipe['ingredients'] as $_) {
                foreach ($recipe['tags'] as $tag) {
                    if (isset($known[$tag])) {
                        $counts[$tag] = ($counts[$tag] ?? 0) + 1;
                    }
                }
            }
        }

        arsort($counts);
        $baseline = array_map('strval', array_slice(array_keys($counts), 0, 3));

        $features = new IngredientTagFeatures($fit['words']);
        $tested = $modelHits = $baselineHits = 0;

        foreach ($test as $recipe) {
            $truth = array_values(array_intersect($recipe['tags'], $fit['tags']));

            if ($truth === []) {
                continue;
            }

            $rows = array_map(fn (array $i): array => $features->row($i), $recipe['ingredients']);

            foreach ($fit['estimator']->proba(new Unlabeled($rows)) as $probabilities) {
                arsort($probabilities);
                $top = array_map('strval', array_slice(array_keys($probabilities), 0, 3));

                $tested++;
                $modelHits += array_intersect($top, $truth) !== [] ? 1 : 0;
                $baselineHits += array_intersect($baseline, $truth) !== [] ? 1 : 0;
            }
        }

        if ($tested === 0) {
            throw new RuntimeException('Geen testrijen met bekende tags.');
        }

        return [
            'train_recipes' => count($train),
            'test_recipes' => count($test),
            'tested_ingredients' => $tested,
            'model_hit_at_3' => round($modelHits / $tested, 3),
            'baseline_hit_at_3' => round($baselineHits / $tested, 3),
            'baseline_tags' => $baseline,
        ];
    }

    /**
     * Per product: de profieltag met de hoogste (gewicht × voorspelde kans).
     * Lege array = geen model of geen overlap met je tags (caller valt terug op regels).
     *
     * @param  iterable<array>  $items
     * @param  array<string, float>  $tagWeights
     * @return array<string, array{tag: string, score: float}>
     */
    public function affinities(iterable $items, array $tagWeights): array
    {
        $model = $this->load();
        $items = collect($items)->values()->all();

        if ($model === null || $items === []) {
            return [];
        }

        $usable = array_intersect_key($tagWeights, array_flip($model['tags']));

        if ($usable === []) {
            return [];
        }

        $rows = array_map(fn (array $item): array => $model['features']->row($item), $items);
        $probabilities = $model['estimator']->proba(new Unlabeled($rows));
        $result = [];

        foreach ($items as $index => $item) {
            $best = ['tag' => '', 'score' => 0.0];

            foreach ($usable as $tag => $weight) {
                $score = (float) $weight * (float) ($probabilities[$index][$tag] ?? 0.0);

                if ($score > $best['score']) {
                    $best = ['tag' => (string) $tag, 'score' => $score];
                }
            }

            $result[(string) $item['code']] = $best;
        }

        return $result;
    }

    private function fit(array $recipes): ?array
    {
        $tagRows = [];

        foreach ($recipes as $recipe) {
            foreach ($recipe['ingredients'] as $_) {
                foreach ($recipe['tags'] as $tag) {
                    $tagRows[$tag] = ($tagRows[$tag] ?? 0) + 1;
                }
            }
        }

        $tags = array_map('strval', array_keys(array_filter($tagRows, fn (int $c): bool => $c >= self::MIN_TAG_ROWS)));

        if (count($tags) < 2) {
            return null;
        }

        $names = [];

        foreach ($recipes as $recipe) {
            foreach ($recipe['ingredients'] as $ingredient) {
                $names[] = $ingredient['name'];
            }
        }

        $words = IngredientTagFeatures::vocabulary($names);
        $features = new IngredientTagFeatures($words);
        $known = array_flip($tags);
        $samples = $labels = [];

        foreach ($recipes as $recipe) {
            foreach ($recipe['ingredients'] as $ingredient) {
                $row = $features->row($ingredient);

                foreach ($recipe['tags'] as $tag) {
                    if (isset($known[$tag])) {
                        $samples[] = $row;
                        $labels[] = $tag;
                    }
                }
            }
        }

        if (count($samples) < self::MIN_SAMPLES) {
            return null;
        }

        $estimator = new RandomForest(new ClassificationTree(8), 100, 0.3, true);
        $estimator->train(new Labeled($samples, $labels));

        return ['estimator' => $estimator, 'words' => $words, 'tags' => $tags, 'samples' => count($samples)];
    }

    /** Tags van alle gebruikers (gedeeld), zonder dieet-tags. */
    private function recipes(): array
    {
        return Recipe::get(['ingredients', 'tags'])
            ->map(function (Recipe $recipe): array {
                $tags = collect((array) ($recipe->tags ?? []))
                    ->map(fn (mixed $tag): string => is_scalar($tag) ? Str::lower(trim((string) $tag)) : '')
                    ->filter(fn (string $tag): bool => $tag !== '' && ! in_array($tag, self::DIETS, true))
                    ->unique()
                    ->values()
                    ->all();

                $ingredients = collect((array) ($recipe->ingredients ?? []))
                    ->filter(fn (mixed $i): bool => is_array($i) && ! empty($i['name']))
                    ->values()
                    ->all();

                return ['tags' => $tags, 'ingredients' => $ingredients];
            })
            ->filter(fn (array $r): bool => $r['tags'] !== [] && $r['ingredients'] !== [])
            ->values()
            ->all();
    }

    private function load(): ?array
    {
        if ($this->attempted) {
            return $this->loaded;
        }

        $this->attempted = true;

        if (! is_readable($this->modelPath()) || ! is_readable($this->metaPath())) {
            return null;
        }

        try {
            $meta = json_decode((string) file_get_contents($this->metaPath()), true, 512, JSON_THROW_ON_ERROR);

            return $this->loaded = [
                'estimator' => PersistentModel::load(new Filesystem($this->modelPath())),
                'features' => new IngredientTagFeatures($meta['words']),
                'tags' => $meta['tags'],
            ];
        } catch (Throwable $e) {
            report($e);

            return null;
        }
    }

    private function modelPath(): string
    {
        return base_path('storage/app/models/ingredient-tags.model');
    }

    private function metaPath(): string
    {
        return base_path('storage/app/models/ingredient-tags.json');
    }
}
