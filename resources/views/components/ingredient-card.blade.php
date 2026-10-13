@props(['ingredient'])

<article {{ $attributes->class('relative overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm') }}>
    @if (!empty($ingredient['image']))
        <img src="{{ $ingredient['image'] }}" alt="{{ $ingredient['name'] }}" class="h-40 w-full object-cover">
    @else
        {{-- placeholder voor images --}}
        <div class="h-40 w-full bg-green-50"></div>
    @endif

    <button type="button"
            onclick="Livewire.dispatch('ingredient-added', { ingredient: @js(\Illuminate\Support\Arr::only($ingredient, ['code', 'name', 'brand', 'image', 'kcal', 'protein', 'carbs', 'fat'])) })"
            aria-label="{{ $ingredient['name'] }} toevoegen"
            title="Toevoegen"
            class="absolute right-3 top-3 flex size-10 cursor-pointer items-center justify-center rounded-full bg-green-700 text-white shadow-md transition hover:scale-105 hover:bg-green-800 focus:outline-none focus-visible:ring-green-700 focus-visible:ring-offset-2">        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5" aria-hidden="true">
            <path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z" />
        </svg>
    </button>

    <div class="p-4">
        <h3 class="text-lg font-semibold text-gray-900">{{ $ingredient['name'] }}</h3>
        <p class="text-sm font-semibold text-green-700">{{ $ingredient['brand'] }}</p>
        @if (!empty($ingredient['category']))
            <p class="mt-2 text-sm text-gray-700">{{ $ingredient['category'] }}</p>
        @endif
        @if (!empty($ingredient['nova']))
            <p class="mt-2 text-sm text-green-700">Nova &middot; {{ $ingredient['nova'] }}</p>
        @endif
        <p class="mt-2 text-sm text-gray-500">{{ $ingredient['kcal'] }} kcal &middot; per 100 g</p>
        <p class="mt-1 text-xs text-gray-500">
            E {{ $ingredient['protein'] }} g &middot; K {{ $ingredient['carbs'] }} g &middot; V {{ $ingredient['fat'] }} g
        </p>
    </div>
</article>
