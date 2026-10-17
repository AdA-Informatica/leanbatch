@props(['recipe', 'actions' => false])

<article {{ $attributes->class('flex h-full flex-col overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm') }}>
    @if ($recipe['cover'])
        <img src="{{ $recipe['cover'] }}" alt="{{ $recipe['title'] }}" class="h-40 w-full object-cover">
    @else
        <div class="flex h-48 w-full items-center justify-center bg-green-50 text-sm text-green-700">
            Geen afbeelding beschikbaar
        </div>
    @endif

    <div class="flex-1 p-4">
        <h3 class="text-lg font-semibold text-gray-900">{{ $recipe['title'] }}</h3>
        <p class="text-sm font-semibold text-green-700">
            {{ $recipe['count'] }} {{ $recipe['count'] === 1 ? 'ingrediënt' : 'ingrediënten' }}
        </p>

        <p class="mt-2 text-sm text-gray-700">
            {{ $recipe['preview'] }}
            @if ($recipe['extra'] > 0)
                <span class="text-gray-500">+ {{ $recipe['extra'] }} meer</span>
            @endif
        </p>

        <p class="mt-2 text-sm text-gray-500">{{ $recipe['totals']['kcal'] }} kcal &middot; totaal</p>
        <p class="mt-1 text-xs text-gray-500">
            E {{ $recipe['totals']['protein'] }} g &middot; K {{ $recipe['totals']['carbs'] }} g &middot; V {{ $recipe['totals']['fat'] }} g
            @if ($recipe['has_pieces']) &middot; excl. stuks @endif
        </p>
    </div>

    @if ($actions && !empty($recipe['id']))
        <div class="grid grid-cols-2 divide-x divide-gray-200 border-t bg-gray-50/60">
            <a href="{{ route('recipes.edit', $recipe['id']) }}"
               class="block py-3 text-center text-sm font-medium text-gray-700 hover:bg-gray-100 hover:text-green-700">
                Bewerken
            </a>

            <form method="POST" action="{{ route('recipes.destroy', $recipe['id']) }}"
                  onsubmit="return confirm('Weet je zeker dat je dit recept wilt verwijderen?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="w-full cursor-pointer py-3 text-center text-sm font-medium text-gray-500 hover:bg-red-50 hover:text-red-600 focus:outline-none">
                    Verwijderen
                </button>
            </form>
        </div>
    @endif
</article>
