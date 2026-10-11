<?php

namespace App\Livewire;

use App\Models\Recipe;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Livewire\Component;

class RecipeForm extends Component
{
    private const string SESSION_KEY = 'recipe_basket';

    private const string TAGS_FILE = 'seeders/generated/recipe-tags.json';

    // Gebruik dezelfde dieet-labels als de Python-recommender.
    private const array DIETS = [
        'vegan',
        'vegetarisch',
        'vis',
        'vlees',
    ];

    public string $title = '';

    public string $diet = '';

    public array $tags = [];

    public array $availableTags = [];

    public array $lines = [];

    /**
     * @throws FileNotFoundException
     */
    public function mount(): void
    {
        // Laad de vaste tags uit het JSON-bestand zodat gebruikers dezelfde labels kiezen.
        $this->availableTags = $this->availableTagOptions();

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

        Recipe::create([
            'account_id' => (string) auth()->id(),
            'title' => trim($this->title),
            'ingredients' => $ingredients,
            'tags' => $recipeTags,
        ]);

        // Ruim het mandje op nadat het recept is opgeslagen.
        session()->forget(self::SESSION_KEY);
        session()->flash('status', 'Recept opgeslagen.');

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
        return session(self::SESSION_KEY, []);
    }

    /**
     * @throws FileNotFoundException
     */
    private function availableTagOptions(): array
    {
        // Laad de vaste tags uit het JSON-bestand.
        return collect(File::json(database_path(self::TAGS_FILE)))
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
