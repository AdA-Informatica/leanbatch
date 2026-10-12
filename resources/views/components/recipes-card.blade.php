@props(['recipe', 'actions' => false])

<article {{ $attributes->class('overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm') }}>
    @if ($recipe['cover'])
        <img src="{{ $recipe['cover'] }}" alt="{{ $recipe['title'] }}" class="h-40 w-full object-cover">
    @else
        <div class="h-40 w-full bg-green-50"></div>
    @endif

    <div class="p-4">
        <h3 class="mt-1 text-lg font-semibold text-gray-900">{{ $recipe['title'] }}</h3>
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

        @if ($actions && !empty($recipe['id']))
            <div class="mt-4 flex items-center gap-3 border-t border-gray-100 pt-3">
                <a href="{{ route('recipes.edit', $recipe['id']) }}"
                   class="text-sm font-medium text-green-700 hover:text-green-800">
                    Bewerken
                </a>

                <form method="POST" action="{{ route('recipes.destroy', $recipe['id']) }}"
                      onsubmit="return confirm('Weet je zeker dat je dit recept wilt verwijderen?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-700">
                        Verwijderen
                    </button>
                </form>
            </div>
        @endif
    </div>
</article>
