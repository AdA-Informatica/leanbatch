<?php

namespace App\Services;

use Illuminate\Support\Collection;

class HomeDataService
{
    // later vervangen voor echte data

    public function nextPrepDay(): array
    {
        $date = now()->next('Sunday');

        return [
            'date' => $date,
            'days_left' => (int)now()->startOfDay()->diffInDays($date->copy()->startOfDay()),
            'planned_meals' => 7,
            'total_meals' => 10,
        ];
    }

    public function weekRecipes(): Collection
    {
        return collect([
            ['day' => 'Maandag', 'title' => 'Kip met rijst & broccoli', 'servings' => 4, 'minutes' => 35, 'icon' => '🍱'],
            ['day' => 'Dinsdag', 'title' => 'Pasta met gehakt', 'servings' => 3, 'minutes' => 30, 'icon' => '🍝'],
            ['day' => 'Donderdag', 'title' => 'Yoghurt bowl', 'servings' => 2, 'minutes' => 10, 'icon' => '🥣'],
        ]);
    }

    public function suggestedProducts(): Collection
    {
        return collect([
            [
                'name' => 'AH Kipfilet',
                'tagline' => 'Veel eiwit · makkelijk te preppen',
                'nutri_score' => 'A',
                'nova' => 1,
                'prep_score' => 87,
                'icon' => '🍗',
            ],
        ]);
    }
}
