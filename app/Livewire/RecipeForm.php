<?php

namespace App\Livewire;

use App\Models\Recipe;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;

class RecipeForm extends Component
{
    private const string SESSION_KEY = 'recipe_basket';

    // Gebruik dezelfde dieet-labels als de Python-recommender.
    private const array DIETS = [
        'vegan',
        'vegetarisch',
        'vis',
        'vlees',
    ];

    // Staat alleen gevuld in tijdens het editen van recepten. Locked voorkomt dat de browser dit id kan wijzigen.
    #[Locked]
    public ?string $recipeId = null;

    public string $title = '';

    public string $diet = '';

    public array $tags = [];

    public array $availableTags = [];

    public array $lines = [];

    public function mount(?string $recipeId = null): void
    {
        // Haal bestaande tags op zodat gebruikers dezelfde labels kiezen.
        $this->availableTags = $this->availableTagOptions();

        if ($recipeId !== null) {
            $this->loadRecipe($recipeId);

            return;
        }

        $items = $this->items();

        if ($items === []) {
            $this->redirectRoute('ingredients');

            return;
        }

        foreach (array_keys($items) as $code) {
            $this->lines[$code] = [
                'quantity' => '',
                'unit' => 'g',
            ];
        }
    }

    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:100'],

            // Elk recept moet een dieettype hebben.
            'diet' => [
                'required',
                'string',
                Rule::in(self::DIETS),
            ],

            // Selecteer minimaal één bestaande tag, maximaal acht.
            'tags' => ['required', 'array', 'min:1', 'max:8'],
            'tags.*' => [
                'required',
                'string',
                Rule::in($this->availableTagOptions()),
            ],

            'lines' => ['required', 'array', 'min:1'],
            'lines.*.quantity' => [
                'required',
                'numeric',
                'gt:0',
                'max:100000',
            ],
            'lines.*.unit' => [
                'required',
                'in:g,ml,stuk',
            ],
        ];
    }

    protected function messages(): array
    {
        return [
            'title.required' => 'Geef je recept een titel.',
            'diet.required' => 'Kies het dieettype van je recept.',
            'tags.required' => 'Selecteer minimaal één tag.',
            'tags.min' => 'Selecteer minimaal één tag.',
            'tags.max' => 'Je kunt maximaal acht tags selecteren.',
            'lines.*.quantity.required' => 'Vul een hoeveelheid in.',
            'lines.*.quantity.numeric' => 'De hoeveelheid moet een getal zijn.',
            'lines.*.quantity.gt' => 'De hoeveelheid moet groter zijn dan 0.',
        ];
    }

    public function save(): void
    {
        $this->validate();

        // Bouw de ingrediënten op met de ingevulde hoeveelheden.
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

        // Combineer het dieettype met de gekozen smaak- of categorietags.
        $recipeTags = array_values(array_unique([
            $this->diet,
            ...$this->tags,
        ]));

        if ($this->recipeId !== null) {
            $this->ownedRecipe()->update([
                'title' => trim($this->title),
                'ingredients' => $ingredients,
                'tags' => $recipeTags,
            ]);

            session()->flash('status', 'Recept bijgewerkt.');
        } else {
            Recipe::create([
                'account_id' => (string) auth()->id(),
                'title' => trim($this->title),
                'ingredients' => $ingredients,
                'tags' => $recipeTags,
            ]);

            // Ruim het mandje op nadat het recept is opgeslagen.
            session()->forget(self::SESSION_KEY);
            session()->flash('status', 'Recept opgeslagen.');
        }

        $this->redirectRoute('recipes');
    }

    public function render(): View
    {
        return view('livewire.recipe-form', [
            'items' => $this->items(),
            'availableTags' => $this->availableTags,
        ]);
    }

    private function items(): array
    {
        // Edit-modus: ingrediënten komen uit het recept, met de barcode als sleutel.
        if ($this->recipeId !== null) {
            return collect($this->ownedRecipe()->ingredients ?? [])
                ->keyBy(fn (array $ingredient) => (string) $ingredient['code'])
                ->all();
        }

        return session(self::SESSION_KEY, []);
    }

    private function ownedRecipe(): Recipe
    {
        $recipe = Recipe::findOrFail($this->recipeId);

        abort_unless($recipe->account_id === (string) auth()->id(), 403);

        return $recipe;
    }

    private function loadRecipe(string $recipeId): void
    {
        $this->recipeId = $recipeId;

        $recipe = $this->ownedRecipe();

        $this->title = (string) $recipe->title;

        // Dieettag en overige tags zitten samen in tags[]; hier splitsen we ze weer.
        $tags = collect($recipe->tags ?? [])
            ->map(fn ($tag) => mb_strtolower(trim((string) $tag)));

        $this->diet = $tags->first(fn ($tag) => in_array($tag, self::DIETS, true)) ?? '';
        $this->tags = $tags
            ->reject(fn ($tag) => in_array($tag, self::DIETS, true))
            ->values()
            ->all();

        foreach ($this->items() as $code => $item) {
            $this->lines[$code] = [
                'quantity' => (string) ($item['quantity'] ?? ''),
                'unit' => $item['unit'] ?? 'g',
            ];
        }
    }

    private function availableTagOptions(): array
    {
        // Verzamel tags uit bestaande recepten in MongoDB.
        return Recipe::query()
            ->whereNotNull('tags')
            ->get(['tags'])
            ->flatMap(fn (Recipe $recipe) => $recipe->tags ?? [])
            ->map(fn ($tag) => is_string($tag)
                ? mb_strtolower(trim($tag))
                : null
            )
            ->filter(fn ($tag) =>
                $tag !== null
                && $tag !== ''
                && !in_array($tag, self::DIETS, true)
            )
            ->unique()
            ->sort()
            ->values()
            ->all();
    }
}
