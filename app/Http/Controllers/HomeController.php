<?php

namespace App\Http\Controllers;

use Illuminate\Support\Collection;

class HomeController extends Controller
{
    public function __invoke()
    {
        return view('home', [
            'prepDay' => $this->nextPrepDay(),
            'recipes' => $this->weekRecipes(),
            'products' => $this->suggestedProducts(),
        ]);
    }

    // ---------------------------------------------------------------
    // TESTDATA: later vervangen door echte data uit MongoDB
    // ---------------------------------------------------------------

    private function nextPrepDay(): array
    {
        $date = now()->next('Sunday');

        return [
            'date' => $date,
            'days_left' => (int)now()->startOfDay()->diffInDays($date->copy()->startOfDay()),
            'planned_meals' => 7,
            'total_meals' => 10,
        ];
    }

    private function weekRecipes(): Collection
    {
        $monday = now()->startOfWeek();

        return collect([
            ['date' => $monday->copy(), 'title' => 'Kip met rijst & broccoli', 'servings' => 4, 'minutes' => 35, 'image' => null],
            ['date' => $monday->copy()->addDay(), 'title' => 'Pasta met gehakt', 'servings' => 3, 'minutes' => 30, 'image' => null],
            ['date' => $monday->copy()->addDays(3), 'title' => 'Yoghurt bowl', 'servings' => 2, 'minutes' => 10, 'image' => null],
        ]);
    }

    private function suggestedProducts(): Collection
    {
        return collect([
            [
                'name' => 'AH Kipfilet',
                'tagline' => 'Veel eiwit, makkelijk te preppen',
                'nutri_score' => 'A',
                'nova' => 1,
                'prep_score' => 87,
                'image' => null,
            ],
        ]);
    }
}
