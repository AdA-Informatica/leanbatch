<?php

namespace App\Http\Controllers;

use App\Jobs\TrainRecommender;
use App\Livewire\RecipeForm;
use App\Models\Recipe;
use App\Models\Tag;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TagController extends Controller
{
    // Alle tags worden op alfabetische volgorde getoond.
    public function index(): View
    {
        $rows = Tag::orderBy('name')->get()->map(fn (Tag $tag) => [
            'tag' => $tag,
            'recipes' => Recipe::where('tags', $tag->name)->count(),
        ]);

        return view('tags', ['rows' => $rows]);
    }

    // Nieuwe tag toevoegen alle gebruikers delen dezelfde tags.
    public function store(Request $request): RedirectResponse
    {
        Tag::create(['name' => $this->validatedName($request)]);

        return back()->with('status', 'Tag toegevoegd.');
    }

    public function update(Request $request, string $tag): RedirectResponse
    {
        $tag = Tag::findOrFail($tag);
        $inUse = Recipe::where('tags', $tag->name)->count();

        if ($inUse > 0) {
            return back()->withErrors([
                'tag' => sprintf(
                    '"%s" is nog gekoppeld aan %d %s en kan niet worden bewerkt.',
                    $tag->name,
                    $inUse,
                    $inUse === 1 ? 'recept' : 'recepten'
                ),
            ]);
        }

        $newName = $this->validatedName($request, $tag);

        if ($newName !== $tag->name) {
            $tag->update(['name' => $newName]);
        }

        return back()->with('status', 'Tag bijgewerkt.');
    }

    public function destroy(string $tag): RedirectResponse
    {
        $tag = Tag::findOrFail($tag);
        $inUse = Recipe::where('tags', $tag->name)->count();

        if ($inUse > 0) {
            return back()->withErrors([
                'tag' => sprintf(
                    '"%s" is nog gekoppeld aan %d %s en kan niet worden verwijderd.',
                    $tag->name,
                    $inUse,
                    $inUse === 1 ? 'recept' : 'recepten'
                ),
            ]);
        }

        $tag->delete();

        return back()->with('status', 'Tag verwijderd.');
    }

    private function validatedName(Request $request, ?Tag $tag = null): string
    {
        // Normaliseren van tag naam.
        $request->merge(['name' => mb_strtolower(trim((string) $request->input('name')))]);

        return $request->validate([
            'name' => [
                'bail',
                'required',
                'string',
                'max:30',
                'regex:/^[\p{L}\p{N}]+(?:[ _-][\p{L}\p{N}]+)*$/u',
                Rule::notIn(RecipeForm::DIETS),
                // Controleer op dubbele namen.
                function (string $attribute, mixed $value, Closure $fail) use ($tag) {
                    $exists = Tag::where('name', $value)
                        ->when($tag, fn ($q) => $q->where($tag->getKeyName(), '!=', $tag->getKey()))
                        ->exists();

                    if ($exists) {
                        $fail('Deze tag bestaat al.');
                    }
                },
            ],
        ], [
            'name.required' => 'Geef de tag een naam.',
            'name.max' => 'Een tag mag maximaal 30 tekens bevatten.',
            'name.regex' => 'Gebruik alleen letters, cijfers en eventueel koppeltekens.',
            'name.not_in' => 'Deze naam is gereserveerd voor een dieettype.',
        ])['name'];
    }
}
