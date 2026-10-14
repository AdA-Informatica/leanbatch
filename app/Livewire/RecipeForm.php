<?php

namespace App\Livewire;

use App\Models\Recipe;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;

class RecipeForm extends Component
{
    private const string SESSION_KEY = 'recipe_basket';

    private const string TAGS_FILE = 'seeders/generated/recipe-tags.json';

    // Bewaart in edit, welk recept bewerkt wordt en de ingevulde velden.
    private const string EDIT_KEY = 'recipe_edit';

    // Gebruik dezelfde dieet-labels als de Python-recommender.
    private const array DIETS = [
        'vegan',
        'vegetarisch',
        'vis',
        'vlees',
    ];

    // Staan alleen gevuld tijdens editen van recepten. Locked voorkomt dat de browser dit id kan wijzigen.
    #[Locked]
    public ?string $recipeId = null;

    public string $title = '';

    public string $diet = '';

    public array $tags = [];

    public array $availableTags = [];

    public array $lines = [];

    /**
     * @throws FileNotFoundException
     */
    public function mount(?string $recipeId = null, bool $resume = false): void
    {
        // Laad de vaste tags uit het JSON-bestand zodat gebruikers dezelfde labels kiezen.
        $this->availableTags = $this->availableTagOptions();

        if ($recipeId !== null) {
            $this->loadRecipe($recipeId, $resume);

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

    /**
     * @throws FileNotFoundException
     */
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
        // Een recept zonder ingrediënten kan niet worden opgeslagen.
        if ($this->items() === []) {
            $this->addError('lines', 'Een recept heeft minimaal één ingrediënt nodig.');

            return;
        }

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

            // Wis ingrediënten mandje en edit gegevens uit de sessie.
            session()->forget([self::SESSION_KEY, self::EDIT_KEY]);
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

    // Tijdens edit haal een ingredient uit het recept er moet minimaal één ingredient overblijven.
    public function removeItem(string $code): void
    {
        if ($this->recipeId === null) {
            return;
        }

        $items = $this->items();

        if (count($items) <= 1) {
            return;
        }

        unset($items[$code], $this->lines[$code]);

        session([self::SESSION_KEY => $items]);
    }

    // Tijdens editen bewaart ingevoerde velden zoals tags titel etc.
    public function addIngredients(): void
    {
        if ($this->recipeId === null) {
            return;
        }

        $this->saveDraft();

        $this->redirectRoute('ingredients');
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

    private function ownedRecipe(): Recipe|Model
    {
        $recipe = Recipe::findOrFail($this->recipeId);

        abort_unless($recipe->account_id === (string) auth()->id(), 403);

        return $recipe;
    }

    private function loadRecipe(string $recipeId, bool $resume): void
    {
        $this->recipeId = $recipeId;

        $recipe = $this->ownedRecipe();

        // Terugkomen van de ingredientenpagina gebruik het bewaarde concept.
        $draft = $resume && session(self::EDIT_KEY . '.id') === $recipeId
            ? session(self::EDIT_KEY . '.draft')
            : null;

        if ($draft !== null) {
            $this->title = (string) ($draft['title'] ?? '');
            $this->diet = (string) ($draft['diet'] ?? '');
            $this->tags = $draft['tags'] ?? [];

            foreach ($this->items() as $code => $item) {
                // Nieuw toegevoegde ingrediënten hebben nog geen hoeveelheid.
                $this->lines[$code] = $draft['lines'][$code] ?? [
                    'quantity' => '',
                    'unit' => 'g',
                ];
            }

            return;
        }

        // Vul het mandje vanuit het recept en onthoud, welk recept het is.
        session([
            self::SESSION_KEY => collect($recipe->ingredients ?? [])
                ->mapWithKeys(fn (array $ingredient) => [
                    (string) $ingredient['code'] => [
                        'code' => (string) $ingredient['code'],
                        'name' => $ingredient['name'],
                        'brand' => $ingredient['brand'] ?? null,
                        'image' => $ingredient['image'] ?? null,
                        'kcal' => $ingredient['kcal'],
                        'protein' => $ingredient['protein'],
                        'carbs' => $ingredient['carbs'],
                        'fat' => $ingredient['fat'],
                    ],
                ])
                ->all(),
            self::EDIT_KEY => ['id' => $recipeId, 'draft' => null],
        ]);

        $this->title = (string) $recipe->title;

        // Dieet tag en overige tags worden hier opgesplitst.
        $tags = collect($recipe->tags ?? [])
            ->map(fn ($tag) => mb_strtolower(trim((string) $tag)));

        $this->diet = $tags->first(fn ($tag) => in_array($tag, self::DIETS, true)) ?? '';
        $this->tags = $tags
            ->reject(fn ($tag) => in_array($tag, self::DIETS, true))
            ->values()
            ->all();

        foreach ($recipe->ingredients ?? [] as $ingredient) {
            $this->lines[(string) $ingredient['code']] = [
                'quantity' => (string) ($ingredient['quantity'] ?? ''),
                'unit' => $ingredient['unit'] ?? 'g',
            ];
        }
    }

    private function saveDraft(): void
    {
        session([
            self::EDIT_KEY => [
                'id' => $this->recipeId,
                'draft' => [
                    'title' => $this->title,
                    'diet' => $this->diet,
                    'tags' => $this->tags,
                    'lines' => $this->lines,
                ],
            ],
        ]);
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
