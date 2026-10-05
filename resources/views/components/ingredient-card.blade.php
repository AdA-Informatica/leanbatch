@props(['ingredient'])

<article {{ $attributes->class('overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm') }}>
    @if (!empty($ingredient['image']))
        <img src="{{ $ingredient['image'] }}" alt="{{ $ingredient['name'] }}" class="h-40 w-full object-cover">
    @else
        {{-- placeholder voor images --}}
        <div class="h-40 w-full bg-green-50"></div>
    @endif

    <div class="p-4">
        <h3 class="mt-1 text-lg font-semibold text-gray-900">{{ $ingredient['name'] }}</h3>
        <p class="text-sm font-semibold text-green-700">{{ $ingredient['brand'] }}</p>
        @if (!empty($ingredient['category']))
            <p class="mt-2 text-sm text-gray-700">
                {{ $ingredient['category'] }}
            </p>
        @endif
        @if (!empty($ingredient['nova']))
            <p class="mt-2 text-sm text-green-700">
                Nova &middot; {{ $ingredient['nova'] }}
            </p>
        @endif
        <p class="mt-2 text-sm text-gray-500">
            {{ $ingredient['kcal'] }} kcal &middot; per 100 g
        </p>
        <p class="mt-1 text-xs text-gray-500">
            E {{ $ingredient['protein'] }} g &middot; K {{ $ingredient['carbs'] }} g &middot; V {{ $ingredient['fat'] }}
            g
        </p>
        <button type="button"
                onclick="Livewire.dispatch('ingredient-added', { ingredient: @js(\Illuminate\Support\Arr::only($ingredient, ['code', 'name', 'brand', 'image', 'kcal', 'protein', 'carbs', 'fat'])) })"
                class="mt-4 w-full cursor-pointer rounded-lg bg-green-700 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2">
            Toevoegen
        </button>
    </div>
</article>
