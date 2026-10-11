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
    // Toon de eerder opgeslagen aanbevelingen voor het ingelogde account.
    public function show(): View
    {
        $accountId = (string) auth()->id();

        $recommendations = Recommendation::where(
            'account_id',
            $accountId
        )->get()->sortByDesc('score')->values();

        // Haal de bijbehorende recepten op uit MongoDB.
        $recipeIds = $recommendations
            ->pluck('recipe_id')
            ->map(fn ($id) => (string) $id)
            ->unique()
            ->values();

        $recipes = $recipeIds->isEmpty()
            ? collect()
            : Recipe::whereIn('_id', $recipeIds->all())
                ->get()
                ->keyBy(fn (Recipe $recipe) => (string) $recipe->getKey());

        // Combineer ieder resultaat met het bijbehorende recept.
        $items = $recommendations->map(function (
            Recommendation $recommendation
        ) use ($recipes) {
            $recipe = $recipes->get((string) $recommendation->recipe_id);

            // Sla resultaten over als het recept niet meer bestaat.
            if (!$recipe) {
                return null;
            }

            return [
                'recipe' => $recipe,
                'score' => (float) $recommendation->score,
                'type' => $recommendation->type,
            ];
        })->filter()->values();

        return view('recommendations', compact('items'));
    }

    // Bereken aanbevelingen via Python en sla ze op in MongoDB.
    public function refresh(): RedirectResponse
    {
        $account = auth()->user();
        $accountId = (string) $account->getKey();

        try {
            // Vraag aanbevelingen op bij de Flask-API.
            $response = Http::acceptJson()
                ->timeout(20)
                ->post(
                    "http://127.0.0.1:5000/recommend/{$accountId}",
                    [
                        'top' => 5,
                        'suggestions' => 5,

                        // Wordt gebruikt zodra smaakprofielen zijn toegevoegd.
                        'taste_profile' => $account->taste_profile ?? null,
                    ]
                );
        } catch (ConnectionException $exception) {
            return back()->withErrors([
                'recommendations' =>
                    'De Python-API is niet bereikbaar. Controleer of Flask draait.',
            ]);
        }

        // Voorkom dat een mislukte Python-aanvraag bestaande data wist.
        if (!$response->successful()) {
            return back()->withErrors([
                'recommendations' =>
                    'Python gaf een fout terug: HTTP ' . $response->status(),
            ]);
        }

        // Lees de berekende resultaten uit de JSON-response.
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
            // Eén recept mag maar één keer per account voorkomen.
            ->unique(fn ($item) => (string) $item['recipe_id'])
            ->values();

        // Laat bestaande aanbevelingen staan als Python niets teruggeeft.
        if ($results->isEmpty()) {
            return back()->with(
                'status',
                'Python heeft geen aanbevelingen gevonden. '
                . 'Je bestaande aanbevelingen zijn behouden.'
            );
        }

        // Controleer of de recept-ID's uit Python echt in Laravel bestaan.
        $recipeIds = $results
            ->pluck('recipe_id')
            ->map(fn ($id) => (string) $id)
            ->unique()
            ->values();

        $existingRecipes = Recipe::whereIn('_id', $recipeIds->all())
            ->get()
            ->keyBy(fn (Recipe $recipe) => (string) $recipe->getKey());

        $validResults = $results->filter(
            fn ($item) => $existingRecipes->has((string) $item['recipe_id'])
        )->values();

        // Wis niets als de twee applicaties niet dezelfde recepten vinden.
        if ($validResults->isEmpty()) {
            return back()->withErrors([
                'recommendations' =>
                    'De recept-ID’s uit Python zijn niet gevonden in Laravel. '
                    . 'Controleer of beide applicaties dezelfde MongoDB gebruiken.',
            ]);
        }

        // Vervang uitsluitend de aanbevelingen van het huidige account.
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
                $validResults->count() . ' aanbevelingen en suggesties opgeslagen.'
            );
    }
}
