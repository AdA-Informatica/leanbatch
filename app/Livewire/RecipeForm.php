<?php

namespace App\Livewire;

use App\Models\Recipe;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class RecipeForm extends Component
{
    private const string SESSION_KEY = 'recipe_basket';

    public string $title = '';

    public array $lines = [];

    public function mount(): void
    {
        $items = $this->items();

        if ($items === []) {
            $this->redirectRoute('ingredients');

            return;
        }

        foreach (array_keys($items) as $code) {
            $this->lines[$code] = ['quantity' => '', 'unit' => 'g'];
        }
    }

    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:100'],
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.quantity' => ['required', 'numeric', 'gt:0', 'max:100000'],
            'lines.*.unit' => ['required', 'in:g,ml,stuk'],
        ];
    }

    protected function messages(): array
    {
        return [
            'title.required' => 'Geef je recept een titel.',
            'lines.*.quantity.required' => 'Vul een hoeveelheid in.',
            'lines.*.quantity.numeric' => 'De hoeveelheid moet een getal zijn.',
            'lines.*.quantity.gt' => 'De hoeveelheid moet groter zijn dan 0.',
        ];
    }

    public function save(): void
    {
        $this->validate();

        $ingredients = collect($this->items())
            ->map(fn (array $item, int|string $code) => [
                'code' => (string) $code,
                'name' => $item['name'],
                'brand' => $item['brand'] ?? null,
                'image' => $item['image'] ?? null,
                'kcal' => $item['kcal'],
                'protein' => $item['protein'],
                'carbs' => $item['carbs'],
                'fat' => $item['fat'],
                'quantity' => (float) $this->lines[$code]['quantity'],
                'unit' => $this->lines[$code]['unit'],
            ])
            ->values()
            ->all();

        Recipe::create([
            'account_id' => auth()->id(),
            'title' => trim($this->title),
            'ingredients' => $ingredients,
        ]);

        session()->forget(self::SESSION_KEY);
        session()->flash('status', 'Recept opgeslagen.');

        $this->redirectRoute('recipes');
    }

    public function render(): View
    {
        return view('livewire.recipe-form', ['items' => $this->items()]);
    }

    private function items(): array
    {
        return session(self::SESSION_KEY, []);
    }
}
