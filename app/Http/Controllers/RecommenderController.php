<?php

namespace App\Http\Controllers;

use App\Models\Recommendation;
use App\Models\Recipe;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Http;

class RecommenderController extends Controller
{
    // Toon de opgeslagen aanbevelingen van het ingelogde account.
    public function show(): View
    {
        $accountId = (string) auth()->id();

        // Sorteer aanbevelingen op de hoogste overeenkomst.
        $recommendations = Recommendation::where(
            'account_id',
            $accountId
        )->get()->sortByDesc('score')->values();

        // Verzamel de ID's van de bijbehorende recepten.
        $recipeIds = $recommendations
            ->pluck('recipe_id')
            ->map(fn ($id) => (string) $id)
            ->unique()
            ->values();

        // Haal de recepten in één keer op uit MongoDB.
        $recipes = $recipeIds->isEmpty()
            ? collect()
            : Recipe::whereIn('_id', $recipeIds->all())
                ->get()
                ->keyBy(fn (Recipe $recipe) => (string) $recipe->getKey());

        // Combineer iedere aanbeveling met de gegevens van het recept.
        $items = $recommendations->map(function (
            Recommendation $recommendation
        ) use ($recipes) {
            $recipe = $recipes->get(
                (string) $recommendation->recipe_id
            );

            // Sla aanbevelingen over waarvan het recept niet meer bestaat.
            if (!$recipe) {
                return null;
            }

            $score = (float) $recommendation->score;

            // Verzamel de ingrediënten voor de receptkaart.
            $ingredients = collect($recipe->ingredients ?? []);

            // Zoek een beschikbare afbeelding bij een ingrediënt.
            $image = $ingredients
                ->pluck('image')
                ->filter()
                ->first();

            // Bewaar maximaal vier ingrediëntnamen voor de weergave.
            $ingredientNames = $ingredients
                ->pluck('name')
                ->filter()
                ->take(4)
                ->implode(', ');

            // Zorg dat de tags als een gewone array beschikbaar zijn.
            $tags = $recipe->tags ?? [];

            if (!is_array($tags)) {
                $tags = [];
            }

            return [
                'recipe' => $recipe,
                'score' => $score,
                'match_label' => $this->matchLabel($score),
                'type' => $recommendation->type,
                'ingredients' => $ingredients,
                'ingredient_count' => $ingredients->count(),
                'image' => $image,
                'ingredient_names' => $ingredientNames,
                'tags' => array_slice($tags, 0, 3),
            ];
        })->filter()->values();

        // Groepeer de resultaten voor de twee secties op de pagina.
        $sections = collect([
            [
                'heading' => 'Aanbevolen recepten',
                'items' => $items
                    ->where('type', Recommendation::TYPE_RECOMMENDATION)
                    ->values(),
            ],
            [
                'heading' => 'Meer recepten om te proberen',
                'items' => $items
                    ->where('type', Recommendation::TYPE_SUGGESTION)
                    ->values(),
            ],
        ])->filter(
            fn ($section) => $section['items']->isNotEmpty()
        )->values();

        return view('recommendations', compact('items', 'sections'));
    }

    // Zet de numerieke overeenkomst om naar een begrijpelijk label.
    private function matchLabel(float $score): string
    {
        if ($score >= 85) {
            return 'Sterke match';
        }

        if ($score >= 65) {
            return 'Goede match';
        }

        if ($score >= 40) {
            return 'Redelijke match';
        }

        return 'Beperkte match';
    }

    // Bereken aanbevelingen via Python en sla ze op in MongoDB.
    public function refresh(): RedirectResponse
    {
        $account = auth()->user();
        $accountId = (string) $account->getKey();

        try {
            // Vraag nieuwe aanbevelingen op bij de Flask-API.
            $response = Http::acceptJson()
                ->timeout(20)
                ->post(
                    "http://127.0.0.1:5000/recommend/{$accountId}",
                    [
                        'top' => 5,
                        'suggestions' => 5,
                        'taste_profile' => $account->taste_profile ?? null,
                    ]
                );
        } catch (ConnectionException $exception) {
            return back()->withErrors([
                'recommendations' =>
                    'De Python-API is niet bereikbaar. Controleer of Flask draait.',
            ]);
        }

        // Behoud bestaande aanbevelingen als Python een fout teruggeeft.
        if (!$response->successful()) {
            return back()->withErrors([
                'recommendations' =>
                    'Python gaf een fout terug: HTTP ' . $response->status(),
            ]);
        }

        // Lees de berekende aanbevelingen uit de JSON-response.
        $results = collect($response->json('recommendations', []))
            ->filter(fn ($item) =>
                is_array($item)
                && isset($item['recipe_id'], $item['score'], $item['type'])
                && is_numeric($item['score'])
                && in_array($item['type'], [
                    Recommendation::TYPE_RECOMMENDATION,
                    Recommendation::TYPE_SUGGESTION,
                ], true)
            )
            // Ieder recept mag maar één keer voorkomen.
            ->unique(fn ($item) => (string) $item['recipe_id'])
            ->values();

        // Laat bestaande gegevens staan als Python niets vindt.
        if ($results->isEmpty()) {
            return back()->with(
                'status',
                'Python heeft geen aanbevelingen gevonden. '
                . 'Je bestaande aanbevelingen zijn behouden.'
            );
        }

        // Controleer of de recept-ID's ook in Laravel bestaan.
        $recipeIds = $results
            ->pluck('recipe_id')
            ->map(fn ($id) => (string) $id)
            ->unique()
            ->values();

        $existingRecipes = Recipe::whereIn('_id', $recipeIds->all())
            ->get()
            ->keyBy(fn (Recipe $recipe) => (string) $recipe->getKey());

        $validResults = $results->filter(
            fn ($item) => $existingRecipes->has(
                (string) $item['recipe_id']
            )
        )->values();

        // Wis niets als Laravel de recepten niet kan vinden.
        if ($validResults->isEmpty()) {
            return back()->withErrors([
                'recommendations' =>
                    'De recept-ID’s uit Python zijn niet gevonden in Laravel. '
                    . 'Controleer of beide applicaties dezelfde MongoDB gebruiken.',
            ]);
        }

        // Vervang alleen de aanbevelingen van het huidige account.
        Recommendation::where('account_id', $accountId)->delete();

        $calculatedAt = now();

        foreach ($validResults as $item) {
            Recommendation::create([
                'account_id' => $accountId,
                'recipe_id' => (string) $item['recipe_id'],
                'score' => (float) $item['score'],
                'type' => $item['type'],
                'calculated_at' => $calculatedAt,
            ]);
        }

        return redirect()
            ->route('recommendations')
            ->with(
                'status',
                $validResults->count()
                . ' aanbevelingen en suggesties opgeslagen.'
            );
    }
}
