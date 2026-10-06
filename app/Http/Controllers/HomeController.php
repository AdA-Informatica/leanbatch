<?php

namespace App\Http\Controllers;

use App\Mapper\RecipeMapper;
use App\Models\Recipe;
use Illuminate\Support\Collection;

final class HomeController extends Controller
{
    public function __construct(
        private readonly RecipeMapper $recipeMapper,
    ) {
    }

    public function index()
    {
        $quotes = config('quotes.sport');

        $recipes = Recipe::whereBelongsTo(auth()->user())
            ->limit(4)
            ->get()
            ->map(fn (Recipe $recipe) => $this->recipeMapper->map($recipe));

        return view('home', [
            'quote' => $quotes[array_rand($quotes)],
            'prepDay' => $this->nextPrepDay(),
            'recipes' => $recipes,
        ]);
    }

    private function nextPrepDay(): array
    {
        $dateNow = now()->startOfDay();
        $daysLeft = (auth()->user()->getPrepDayInt() - $dateNow->dayOfWeek + 7) % 7;

        return [
            'date' => $dateNow->copy()->addDays($daysLeft),
            'daysLeft' => $daysLeft,
        ];
    }
}
