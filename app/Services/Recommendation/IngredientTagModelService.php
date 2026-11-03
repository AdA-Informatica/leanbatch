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

/**
 * Voorspelt per OFF-product hoe goed het past bij recepttags.
 *
 * Training: elk ingrediënt in een recept wordt één rij (macro's + naamwoorden),
 * met de tags van dat recept als label. Het RandomForest leert zo welke
 * producteigenschappen bij welke tag horen. De uitkomst is een kans per tag,
 * die PrepScoreService gebruikt voor een kleine bonus in de smaakscore.
 */
final class IngredientTagModelService
{
    // Diet staat apart van tags dus deze worden niet meegenomen bij het trainen
    private const array DIETS = ['vegan', 'vegetarisch', 'vis', 'vlees'];

    // Een tag moet in minimaal zoveel trainingsrijen voorkomen
    private const int MIN_TAG_ROWS = 5;

    // Onder zoveel rijen trainen is nutteloos en wordt er geen model teruggegeven
    private const int MIN_SAMPLES = 20;

    private bool $attempted = false;
    private ?array $loaded = null;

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
     * Meet of het model beter voorspelt dan een simpele baseline
     *
     * We splitsen per recept (80% train, 20% test), zodat hetzelfde recept nooit
     * in beide sets zit. De seed maakt de split herhaalbaar; met meerdere seeds
     * zie je hoeveel de uitkomst door toeval schuift
     *
     * Hit@3: zit minstens één echte tag van het recept in de 3 tags met de hoogste
     * voorspelde kans. Dit wordt per ingrediëntrij geteld, dus recepten met veel
     * ingrediënten wegen zwaarder mee
     *
     * Baseline: voorspel voor elk ingrediënt steeds de 3 meest voorkomende tags.
     * Het model moet hier bovenuit komen om iets te bewijzen
     *
     * @param  array|null  $recipes  eigen recepten voor tests; standaard de echte recepten
     */
    public function evaluate(?array $recipes = null, int $seed = 42): array
    {
        $recipes ??= $this->recipes();

        // Dezelfde split bij elke run, zodat uitkomsten vergelijkbaar zijn
        mt_srand($seed);
        shuffle($recipes);

        $cut = (int) floor(count($recipes) * 0.8);
        $train = array_slice($recipes, 0, $cut);
        $test = array_slice($recipes, $cut);

        $fit = $this->fit($train);

        if ($fit === null || $test === []) {
            throw new RuntimeException('Te weinig data om te evalueren.');
        }

        // Baseline bepalen op trainingsset, tel per tag hoevaak deze voorkomt en pak de 3 meest voorkomende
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

            // Alleen tags die het model kent tellen mee, anders kan het model ze nooit raden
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
     * Geeft per product de tag uit het profiel van de gebruiker die er het best bij past
     *
     * Score = tagaandeel van de gebruiker * kans die het model aan die tag geeft.
     * Resultaat: [productcode => ['tag' => ..., 'score' => ...]]. Leeg als er geen
     * model is of geen enkele tag van de gebruiker het model bekend is, de smaakscore
     * valt dan terug op keywords
     */
    public function affinities(iterable $items, array $tagWeights): array
    {
        $model = $this->load();
        $items = collect($items)->values()->all();

        if ($model === null || $items === []) {
            return [];
        }

        // Alleen tags die de gebruiker heeft en die het model kent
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

        // Tags die te weinig voorkomen worden weggefilterd, het model kan er niet genoeg van leren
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

        // Woordenlijst alleen uit de trainingsrecepten, anders lekt testdata in de features
        $words = IngredientTagFeatures::vocabulary($names);
        $features = new IngredientTagFeatures($words);
        $known = array_flip($tags);
        $samples = $labels = [];

        foreach ($recipes as $recipe) {
            // Eén rij per ingredient tagpaar: heeft een recept 3 tags, dan komt dezelfde ingredientrij 3 keer voor, elk met een ander label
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

        // RandomForest 100 bomen van maximaal 8 niveaus diep. Elke boom ziet 30% van de data (0.3), en true zorgt dat zeldzame tags niet wegvallen door veel voorkomende tags
        $estimator = new RandomForest(new ClassificationTree(8), 100, 0.3, true);
        $estimator->train(new Labeled($samples, $labels));

        return ['estimator' => $estimator, 'words' => $words, 'tags' => $tags, 'samples' => count($samples)];
    }

    /**
     * Alle recepten van alle gebruikers (het model wordt gedeeld), met opgeschoonde
     * tags en ingrediënten. Dieettags blijven buiten beschouwing; recepten zonder
     * tags of ingrediënten vallen af omdat ze geen trainingsvoorbeeld opleveren.
     */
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

    // Het model wordt per request maximaal één keer van schijf geladen. Mislukt dat doordat er geen model is dan wordt er een null terug gegeven en valt te score terug op keywords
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
