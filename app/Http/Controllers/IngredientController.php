<?php

namespace App\Http\Controllers;

use Illuminate\Support\Collection;

class IngredientController extends Controller
{
    public function index()
    {
        return view('ingredients', [
            'ingredients' => $this->ingredients(),
        ]);
    }

    private function ingredients(): Collection
    {
        return collect([
            ['name' => 'Kipfilet', 'category' => 'Vlees', 'kcal' => 110, 'protein' => 23, 'carbs' => 0, 'fat' => 2, 'image' => null],
            ['name' => 'Havermout', 'category' => 'Granen', 'kcal' => 372, 'protein' => 13, 'carbs' => 60, 'fat' => 7, 'image' => null],
            ['name' => 'Broccoli', 'category' => 'Groente', 'kcal' => 34, 'protein' => 3, 'carbs' => 7, 'fat' => 0.4, 'image' => null],
            ['name' => 'Griekse yoghurt', 'category' => 'Zuivel', 'kcal' => 97, 'protein' => 9, 'carbs' => 4, 'fat' => 5, 'image' => null],
        ]);
    }
}
