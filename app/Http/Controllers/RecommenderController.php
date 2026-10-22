<?php

namespace App\Http\Controllers;

use App\Mapper\RecipeMapper;
use App\Models\Recipe;
use App\Models\Recommendation;
use App\Models\UserEvent;
use App\Services\RecommendationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use RuntimeException;

final class RecommenderController extends Controller
{
    private const array SECTIONS = [
        'aanbeveling' => 'Aanbevolen recepten',
        'suggestie' => 'Meer recepten om te proberen',
    ];

    private const int TAG_COUNT = 3;

    public function __construct(
        private readonly RecipeMapper $recipeMapper,
        private readonly RecommendationService $recommendationService,
    ) {
    }

    // Toon de opgeslagen aanbevelingen voor het ingelogde account.
    public function show(): View
    {
        $recommendations = Recommendation::where('account_id', (string) auth()->id())
            ->get()
            ->sortByDesc('score');

        $recipes = Recipe::whereIn('_id', $recommendations->pluck('recipe_id')->all())
            ->get()
            ->keyBy(fn (Recipe $recipe): string => (string) $recipe->getKey());

        $recommendedRecipes = $recommendations
            ->filter(fn (Recommendation $recommendation): bool => $recipes->has((string) $recommendation->recipe_id))
            ->map(function (Recommendation $recommendation) use ($recipes): array {
                /** @var Recipe $recipe */
                $recipe = $recipes->get((string) $recommendation->recipe_id);
                $mapped = $this->recipeMapper->map($recipe);

                return [
                    ...$mapped,
                    'tags' => array_slice($recipe->tags ?? [], 0, self::TAG_COUNT),
                    'type' => $recommendation->type,
                    'model_version' => $recommendation->model_version ?? 'onbekend',
                    'reasons' => $this->buildReasons($recommendation, $mapped['count']),
                ];
            })
            ->values();

        // Groepeer per type en laat lege secties weg.
        $sections = collect(self::SECTIONS)
            ->map(fn (string $heading, string $type): array => [
                'heading' => $heading,
                'recipes' => $recommendedRecipes->where('type', $type)->values(),
            ])
            ->filter(fn (array $section): bool => $section['recipes']->isNotEmpty());

        return view('recipes.recommendations', compact('sections'));
    }

    // Bereken aanbevelingen met het getrainde model en sla ze op.
    public function refresh(): RedirectResponse
    {
        $account = auth()->user();

        try {
            $count = $this->recommendationService->refresh(
                (string) $account->getKey(),
                $account->taste_profile ?? null,
            );
        } catch (RuntimeException) {
            return back()->withErrors([
                'recommendations' => 'Het machine learning model kon niet getraind worden. Neem contact op met de developers.',
            ]);
        }

        if ($count === 0) {
            return back()->with('status', 'Geen aanbevelingen gevonden. Je bestaande aanbevelingen zijn behouden.');
        }

        return redirect()
            ->route('recommendations')
            ->with('status', "$count aanbevelingen en suggesties opgeslagen.");
    }

    // Bouw de pills; waarden met 0 overeenkomsten en oude aanbevelingen worden weggelaten.
    private function buildReasons(Recommendation $recommendation, int $ingredientCount): array
    {
        $ingredients = $recommendation->matching_ingredients;
        $tags = $recommendation->matching_tags;
        $reasons = [];

        if ($ingredients > 0) {
            $reasons[] = sprintf('%d van %d ingrediënten', $ingredients, $ingredientCount);
        }

        if ($tags > 0) {
            $reasons[] = sprintf('%d %s', $tags, $tags === 1 ? 'tag' : 'tags');
        }

        return $reasons;
    }

    public function resetEvents(): RedirectResponse
    {
        UserEvent::where('account_id', (string) auth()->id())->delete();

        return redirect()
            ->route('recommendations')
            ->with('status', 'Je interactiegegevens zijn gereset. Genereer opnieuw aanbevelingen.');
    }
}
