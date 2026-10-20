<?php

namespace App\Services\Recommendation;

use App\Models\Recommendation;
use Rubix\ML\Datasets\Labeled;
use Rubix\ML\Graph\Trees\BallTree;
use Rubix\ML\Kernels\Distance\Jaccard;
use RuntimeException;
use JsonException;

final class RecipeModelService
{
    private const string MODEL_VERSION = 'v2';
    private const int MIN_SUGGESTION_SCORE = 20;

    public function __construct(
        private readonly RecipeFeatureService      $features,
        private readonly RecipeTasteProfileService $profiles,
        private readonly RecipeModelStoreService   $storage,
    ) {}

    /**
     * @throws JsonException
     */
    public function fit(array $recipes): void
    {
        if ($recipes === []) {
            throw new RuntimeException('Recommender model needs at least one recipe.');
        }

        $built = $this->features->build($recipes);
        $vocabulary = $built['vocabulary'];
        $entries = $built['recipes'];
        $weights = $this->features->featureWeights($vocabulary);

        $samples = array_map(
            fn (array $entry): array => $this->features->vector(
                count($vocabulary),
                $entry['features'],
                $weights
            ),
            $entries
        );

        $tree = new BallTree(30, new Jaccard);
        $tree->grow(Labeled::build($samples, array_column($entries, 'id')));

        $this->storage->save([
            'vocabulary' => $vocabulary,
            'recipes' => $entries,
            'tree' => $tree,
        ]);
    }

    public function recommend(
        string $accountId,
        int $topN = 5,
        int $suggestionsN = 5,
        ?array $tasteProfile = null,
    ): array {
        $model = $this->storage->load();
        $recipes = $model['recipes'];
        $vocabulary = $model['vocabulary'];
        $weights = $this->features->featureWeights($vocabulary);

        $own = [];

        foreach ($recipes as $i => $recipe) {
            if ($recipe['account_id'] === $accountId) {
                $own[] = $i;
            }
        }

        [$diet, $profileWeights, $ignoredRecipeIds, $matchProfileIndexes] =
            $this->profiles->resolve(
                $accountId,
                $recipes,
                $own,
                $vocabulary,
                $tasteProfile
            );

        $profileIndexes = array_keys($profileWeights);

        if ($profileIndexes === []) {
            return [];
        }

        $profileVector = $this->features->weightedVector(
            count($vocabulary),
            $profileWeights,
            $weights,
        );

        [, $labels, $distances] = $model['tree']->nearest(
            $profileVector,
            count($recipes)
        );

        $scoreById = [];

        foreach ($labels as $n => $id) {
            $similarity = min(1.0, max(0.0, 1 - $distances[$n]));
            $scoreById[(string) $id] = sqrt($similarity) * 100;
        }

        $scores = [];
        $candidates = [];

        foreach ($recipes as $i => $recipe) {
            $scores[$i] = $scoreById[$recipe['id']] ?? 0.0;

            if (
                ! in_array($i, $own, true)
                && ! in_array($recipe['id'], $ignoredRecipeIds, true)
                && $this->profiles->matchesDiet($recipe['tags'], $diet)
            ) {
                $candidates[] = $i;
            }
        }

        usort(
            $candidates,
            fn (int $a, int $b): int => $scores[$b] <=> $scores[$a]
        );

        $top = array_slice($candidates, 0, max(0, $topN));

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
            $matches = $this->features->matchCounts(
                $recipes[$i]['features'],
                $matchProfileIndexes,
                $featureNames
            );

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
}
