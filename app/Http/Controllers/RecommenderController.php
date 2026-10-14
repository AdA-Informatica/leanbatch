<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Recommendation;
use App\Services\RecommendationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use RuntimeException;

final class RecommenderController extends Controller
{
    // Toon de opgeslagen aanbevelingen voor het ingelogde account.
    public function show(): View
    {
        $recommendations = Recommendation::where('account_id', (string) auth()->id())
            ->get()
            ->sortByDesc('score');

        $recipes = Recipe::whereIn('_id', $recommendations->pluck('recipe_id')->all())
            ->get()
            ->keyBy(fn (Recipe $recipe): string => (string) $recipe->getKey());

        // Sla resultaten over als het recept niet meer bestaat.
        $items = $recommendations
            ->filter(fn (Recommendation $recommendation): bool => $recipes->has((string) $recommendation->recipe_id))
            ->map(fn (Recommendation $recommendation): array => [
                'recipe' => $recipes->get((string) $recommendation->recipe_id),
                'score' => (float) $recommendation->score,
                'type' => $recommendation->type,
            ])
            ->values();

        return view('recipes.recommendations', compact('items'));
    }

    // Bereken aanbevelingen met het getrainde model en sla ze op.
    // Bereken aanbevelingen met het getrainde model en sla ze op.
    public function refresh(RecommendationService $recommendations): RedirectResponse
    {
        $account = auth()->user();

        try {
            $count = $recommendations->refresh(
                (string) $account->getKey(),
                $account->taste_profile ?? null,
            );
        } catch (RuntimeException) {
            return back()->withErrors([
                'recommendations' => 'Het machine learning model is nog niet getraind. Neem contact op met de developers.',
            ]);
        }

        if ($count === 0) {
            return back()->with('status', 'Geen aanbevelingen gevonden. Je bestaande aanbevelingen zijn behouden.');
        }

        return redirect()
            ->route('recommendations')
            ->with('status', "$count aanbevelingen en suggesties opgeslagen.");
    }
}
