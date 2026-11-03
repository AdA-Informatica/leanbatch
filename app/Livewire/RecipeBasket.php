<?php

namespace App\Livewire;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\On;
use Livewire\Component;

class RecipeBasket extends Component
{
    private const string SESSION_KEY = 'recipe_basket';

    public array $items = [];

    public function mount(): void
    {
        $this->items = session(self::SESSION_KEY, []);
    }

    // Livewire link naar een button in de blade file ingredient-card.blade.php
    #[On('ingredient-added')]
    public function add(array $ingredient): void
    {
        $code = (string) ($ingredient['code'] ?? '');

        if ($code === '' || isset($this->items[$code])) {
            return;
        }

        $this->items[$code] = [
            'code' => $code,
            'name' => (string) ($ingredient['name'] ?? ''),
            'brand' => $ingredient['brand'] ?? null,
            'image' => $ingredient['image'] ?? null,
            'kcal' => (float) ($ingredient['kcal'] ?? 0),
            'protein' => (float) ($ingredient['protein'] ?? 0),
            'carbs' => (float) ($ingredient['carbs'] ?? 0),
            'fat' => (float) ($ingredient['fat'] ?? 0),
        ];

        $this->persist();

        $this->dispatch('basket-toast', name: $ingredient['name']);
    }

    // Code om dubbele ingredienten te voorkomen.
    public function remove(string $code): void
    {
        unset($this->items[$code]);

        $this->persist();
    }

    public function clear(): void
    {
        $this->items = [];
        $this->persist();
    }

    public function render(): View
    {
        return view('livewire.recipe-basket');
    }

    private function persist(): void
    {
        session([self::SESSION_KEY => $this->items]);
    }
}
