<?php

namespace App\Services\Recommendation;

use Illuminate\Support\Facades\File;
use JsonException;
use RuntimeException;

final class RecipeModelStoreService
{
    private ?array $model = null;

    /**
     * @throws JsonException
     */
    public function save(array $model): void
    {
        File::ensureDirectoryExists(dirname($this->modelPath()));

        file_put_contents(
            $this->vocabularyPath(),
            json_encode(
                $model['vocabulary'],
                JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR
            )
        );

        file_put_contents(
            $this->modelPath(),
            serialize([
                'recipes' => $model['recipes'],
                'tree' => $model['tree'],
            ])
        );

        $this->model = $model;
    }

    public function load(): array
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
        $vocabulary = json_decode(
            (string) file_get_contents($this->vocabularyPath()),
            true
        );

        if (! is_array($model) || ! is_array($vocabulary)) {
            throw new RuntimeException('Recommender model is corrupt.');
        }

        return $this->model = ['vocabulary' => $vocabulary] + $model;
    }

    private function modelPath(): string
    {
        return base_path('storage/app/models/recipe-recommender.model');
    }

    private function vocabularyPath(): string
    {
        return base_path('storage/app/models/vocabulary.json');
    }
}
