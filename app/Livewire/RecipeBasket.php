<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;

class RecipeBasket extends Component
{
    private const SESSION_KEY = 'recipe_basket';

    public array $items = [];

    public function mount(): void
    {
        $this->items = session(self::SESSION_KEY, []);
    }

    #[On('ingredient-added')]
    public function add(array $ingredient): void
    {
        $code = (string) ($ingredient['code'] ?? '');

        if ($code === '' || collect($this->items)->contains('code', $code)) {
            return;
        }

        $this->items[] = [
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
    }

    public function remove(string $code): void
    {
        $this->items = collect($this->items)
            ->reject(fn (array $item) => $item['code'] === $code)
            ->values()
            ->all();

        $this->persist();
    }

    public function clear(): void
    {
        $this->items = [];
        $this->persist();
    }

    public function render()
    {
        return view('livewire.recipe-basket');
    }

    private function persist(): void
    {
        session([self::SESSION_KEY => $this->items]);
    }
}
