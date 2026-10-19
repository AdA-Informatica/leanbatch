<?php

namespace App\Services;

use App\Models\Recommendation;
use Illuminate\Support\Facades\File;
use Rubix\ML\Datasets\Labeled;
use Rubix\ML\Graph\Trees\BallTree;
use Rubix\ML\Kernels\Distance\Jaccard;
use RuntimeException;
use JsonException;

final class RecipeRecommenderService
{
    private const string MODEL_VERSION = 'v2';
    private const int MIN_SUGGESTION_SCORE = 20;
    // tags tellen voor 50% mee; ingrediënten blijven op 100%.
    private const float TAG_WEIGHT = 0.50;
    // Van streng naar minder streng.
    private const array DIETS = ['vegan', 'vegetarisch', 'vis', 'vlees'];
    private ?array $model = null;

    /**
     * Bouwt de KNN-boom uit alle recepten en slaat het model op.
     *
     * @param list<array<string, mixed>> $recipes
     * @throws JsonException
     */
    public function fit(array $recipes): void
    {
        if ($recipes === []) {
            throw new RuntimeException('Recommender model needs at least one recipe.');
        }

        // Iedere ingrediënt en tag wordt één kolom.
        $vocabulary = [];
        $entries = [];

        foreach ($recipes as $recipe) {
            $indexes = [];

            foreach ($this->recipeFeatures($recipe) as $feature) {
                $vocabulary[$feature] ??= count($vocabulary);
                $indexes[] = $vocabulary[$feature];
            }

            $entries[] = [
                'id' => (string) $recipe['id'],
                'account_id' => (string) ($recipe['account_id'] ?? ''),
                'tags' => array_map(
                    fn (mixed $tag): string => $this->normalize($tag),
                    is_array($recipe['tags'] ?? null) ? $recipe['tags'] : []
                ),
                'features' => $indexes,
            ];
        }

        $weights = $this->featureWeights($vocabulary);
        $samples = array_map(
            fn (array $entry): array => $this->vector(count($vocabulary), $entry['features'], $weights),
            $entries
        );

        // KNN met Jaccard-afstand, labels zijn de recept-id's.
        $tree = new BallTree(30, new Jaccard);
        $tree->grow(Labeled::build($samples, array_column($entries, 'id')));

        $this->model = [
            'vocabulary' => $vocabulary,
            'recipes' => $entries,
            'tree' => $tree,
        ];

        $this->save();
    }

    /**
     * @param  array<string, mixed>|null  $tasteProfile
     * @return list<array{recipe_id: string, score: float, type: string, model_version: string, matching_ingredients: int, matching_tags: int}>
     */
    public function recommend(
        string $accountId,
        int $topN = 5,
        int $suggestionsN = 5,
        ?array $tasteProfile = null,
    ): array {
        $model = $this->load();
        $recipes = $model['recipes'];
        $vocabulary = $model['vocabulary'];
        $weights = $this->featureWeights($vocabulary);

        // Zoek de recepten die bij de gebruiker horen.
        $own = [];

        foreach ($recipes as $i => $recipe) {
            if ($recipe['account_id'] === $accountId) {
                $own[] = $i;
            }
        }

        [$diet, $profileFeatures] = $this->tasteProfile($tasteProfile);

        // Gebruik eigen recepten als profiel: een kenmerk moet in
        // minstens de helft van de eigen recepten voorkomen.
        $profileIndexes = [];
        $ownWithFeatures = array_filter(
            $own,
            fn (int $i): bool => $recipes[$i]['features'] !== []
        );

        if ($ownWithFeatures !== []) {
            $counts = [];

            foreach ($own as $i) {
                foreach ($recipes[$i]['features'] as $index) {
                    $counts[$index] = ($counts[$index] ?? 0) + 1;
                }
            }

            foreach ($counts as $index => $count) {
                if ($count * 2 >= count($own)) {
                    $profileIndexes[] = $index;
                }
            }
        } else {
            // Gebruik anders de smaakvoorkeuren.
            foreach ($profileFeatures as $feature) {
                if (isset($vocabulary[$feature])) {
                    $profileIndexes[] = $vocabulary[$feature];
                }
            }
        }

        // Zonder kenmerken kan geen overeenkomst worden berekend.
        if ($profileIndexes === []) {
            return [];
        }

        // KNN: zoek alle recepten, gesorteerd op Jaccard-afstand.
        $profileVector = $this->vector(count($vocabulary), $profileIndexes, $weights);

        [, $labels, $distances] = $model['tree']->nearest($profileVector, count($recipes));

        // Score = wortel van de gelijkenis (1 - afstand) keer 100.
        $scoreById = [];

        foreach ($labels as $n => $id) {
            $similarity = min(1.0, max(0.0, 1 - $distances[$n]));
            $scoreById[(string) $id] = sqrt($similarity) * 100;
        }

        // Verwijder eigen recepten en controleer het dieet.
        $scores = [];
        $candidates = [];

        foreach ($recipes as $i => $recipe) {
            $scores[$i] = $scoreById[$recipe['id']] ?? 0.0;

            if (! in_array($i, $own, true) && $this->matchesDiet($recipe['tags'], $diet)) {
                $candidates[] = $i;
            }
        }

        // Stabiele sortering: hoogste score bovenaan.
        usort($candidates, fn (int $a, int $b): int => $scores[$b] <=> $scores[$a]);

        $top = array_slice($candidates, 0, max(0, $topN));

        // Aanvullende matches met minstens 20 punten, iets verderop
        // in de lijst gekozen voor meer variatie.
        $remaining = array_values(array_filter(
            array_slice($candidates, max(0, $topN)),
            fn (int $i): bool => $scores[$i] >= self::MIN_SUGGESTION_SCORE
        ));

        $suggestions = array_slice(
            $remaining,
            intdiv(count($remaining), 3),
            max(0, $suggestionsN)
        );

        $types = array_fill_keys($top, Recommendation::TYPE_RECOMMENDATION)
            + array_fill_keys($suggestions, Recommendation::TYPE_SUGGESTION);

        $featureNames = array_flip($vocabulary);
        $results = [];

        foreach ($types as $i => $type) {
            $matches = $this->matchCounts($recipes[$i]['features'], $profileIndexes, $featureNames);

            $results[] = [
                'recipe_id' => $recipes[$i]['id'],
                'score' => round($scores[$i], 2),
                'type' => $type,
                'model_version' => self::MODEL_VERSION,
                'matching_ingredients' => $matches['ingredients'],
                'matching_tags' => $matches['tags'],
            ];
        }

        return $results;
    }

    /**
     * @param  array<string, mixed>  $recipe
     * @return list<string>
     */
    private function recipeFeatures(array $recipe): array
    {
        $features = [];

        foreach ($recipe['ingredients'] ?? [] as $ingredient) {
            $code = is_array($ingredient) ? ($ingredient['code'] ?? null) : null;

            if ($code !== null && $code !== '' && $code !== false) {
                $features["ingredient:$code"] = true;
            }
        }

        foreach ($recipe['tags'] ?? [] as $tag) {
            $tag = $this->normalize($tag);

            if ($tag !== '') {
                $features["tag:$tag"] = true;
            }
        }

        return array_keys($features);
    }

    /**
     * Telt hoeveel kenmerken van een recept overeenkomen met het profiel.
     *
     * @param  list<int>  $recipeFeatures
     * @param  list<int>  $profileIndexes
     * @param  array<int, string>  $featureNames
     * @return array{ingredients: int, tags: int}
     */
    private function matchCounts(array $recipeFeatures, array $profileIndexes, array $featureNames): array
    {
        $counts = ['ingredients' => 0, 'tags' => 0];

        foreach (array_intersect($recipeFeatures, $profileIndexes) as $index) {
            $counts[str_starts_with($featureNames[$index], 'tag:') ? 'tags' : 'ingredients']++;
        }

        return $counts;
    }

    /**
     * @param  array<string, mixed>|null  $tasteProfile
     * @return array{0: string|null, 1: list<string>}
     */
    private function tasteProfile(?array $tasteProfile): array
    {
        if ($tasteProfile === null) {
            return [null, []];
        }

        $diet = $tasteProfile['diet'] ?? null;

        // Accepteer alleen bekende dieet-waarden.
        if (! in_array($diet, self::DIETS, true)) {
            $diet = null;
        }

        $preferences = $tasteProfile['preferences'] ?? [];
        $features = [];

        foreach (is_array($preferences) ? $preferences : [] as $preference) {
            $preference = $this->normalize($preference);

            if ($preference !== '') {
                $features["tag:$preference"] = true;
            }
        }

        if ($diet !== null) {
            $features["tag:$diet"] = true;
        }

        return [$diet, array_keys($features)];
    }

    /**
     * @param  list<string>  $tags
     */
    private function matchesDiet(array $tags, ?string $diet): bool
    {
        // Zonder dieet-voorkeur gelden er geen beperkingen.
        if ($diet === null) {
            return true;
        }

        $recipeDiets = array_intersect($tags, self::DIETS);

        // Recepten zonder dieet-label worden niet getoond
        // wanneer de gebruiker een dieet heeft gekozen.
        if ($recipeDiets === []) {
            return false;
        }

        $limit = array_search($diet, self::DIETS, true);

        // Een strenger dieet past ook bij een minder streng dieet.
        foreach ($recipeDiets as $recipeDiet) {
            if (array_search($recipeDiet, self::DIETS, true) <= $limit) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  list<int>  $indexes
     * @param  list<float>  $weights
     * @return list<float>
     */
    private function vector(int $width, array $indexes, array $weights): array
    {
        $vector = array_fill(0, $width, 0.0);

        foreach ($indexes as $index) {
            $vector[$index] = $weights[$index];
        }

        return $vector;
    }

    /**
     * @param  array<string, int>  $vocabulary
     * @return list<float>
     */
    private function featureWeights(array $vocabulary): array
    {
        $weights = array_fill(0, count($vocabulary), 1.0);

        foreach ($vocabulary as $feature => $index) {
            if (str_starts_with($feature, 'tag:')) {
                $weights[$index] = self::TAG_WEIGHT;
            }
        }

        return $weights;
    }

    private function normalize(mixed $value): string
    {
        return is_scalar($value) ? mb_strtolower(trim((string) $value)) : '';
    }

    private function modelPath(): string
    {
        return base_path('storage/app/models/recipe-recommender.model');
    }

    private function vocabularyPath(): string
    {
        return base_path('storage/app/models/vocabulary.json');
    }

    /**
     * @throws JsonException
     */
    private function save(): void
    {
        File::ensureDirectoryExists(dirname($this->modelPath()));

        file_put_contents(
            $this->vocabularyPath(),
            json_encode($this->model['vocabulary'], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR)
        );

        file_put_contents($this->modelPath(), serialize([
            'recipes' => $this->model['recipes'],
            'tree' => $this->model['tree'],
        ]));
    }

    private function load(): array
    {
        if ($this->model !== null) {
            return $this->model;
        }

        foreach ([$this->vocabularyPath(), $this->modelPath()] as $path) {
            if (! is_readable($path)) {
                throw new RuntimeException("Recommender model is not readable: $path");
            }
        }

        $model = unserialize((string) file_get_contents($this->modelPath()));
        $vocabulary = json_decode((string) file_get_contents($this->vocabularyPath()), true);

        if (! is_array($model) || ! is_array($vocabulary)) {
            throw new RuntimeException('Recommender model is corrupt.');
        }

        return $this->model = ['vocabulary' => $vocabulary] + $model;
    }
}
