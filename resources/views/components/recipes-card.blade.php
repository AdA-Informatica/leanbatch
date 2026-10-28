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
            <div class="grid grid-cols-2 gap-3 border-t border-gray-200 bg-gray-50/60 p-3">
                <a href="{{ route('recipes.edit', $recipe['id']) }}"
                   class="inline-flex items-center justify-center gap-2 rounded-full border border-green-700 bg-white px-4 py-2.5 text-sm font-semibold text-green-700 transition hover:bg-green-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M13.586 3.586a2 2 0 1 1 2.828 2.828l-.793.793-2.828-2.828.793-.793ZM11.379 5.793 3 14.172V17h2.828l8.38-8.379-2.83-2.828Z" />
                    </svg>
                    Bewerken
                </a>

                <form method="POST" action="{{ route('recipes.destroy', $recipe['id']) }}"
                      onsubmit="return confirm('Weet je zeker dat je dit recept wilt verwijderen?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-full border border-red-600 bg-white px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600 focus-visible:ring-offset-2">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M8 2.75A1.75 1.75 0 0 0 6.25 4.5v.25H4a.75.75 0 0 0 0 1.5h.75l.68 9.02A2.5 2.5 0 0 0 7.92 17.5h4.16a2.5 2.5 0 0 0 2.49-2.23l.68-9.02H16a.75.75 0 0 0 0-1.5h-2.25V4.5A1.75 1.75 0 0 0 12 2.75H8Zm4.25 2V4.5a.25.25 0 0 0-.25-.25H8a.25.25 0 0 0-.25.25v.25h4.5Zm-4 3a.75.75 0 0 1 .75.75v5a.75.75 0 0 1-1.5 0v-5a.75.75 0 0 1 .75-.75Zm3.5.75a.75.75 0 0 0-1.5 0v5a.75.75 0 0 0 1.5 0v-5Z" clip-rule="evenodd" />
                        </svg>
                        Verwijderen
                    </button>
                </form>
            </div>
        @endif
</article>
