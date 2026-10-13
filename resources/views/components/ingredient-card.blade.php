@props(['ingredient'])

<article {{ $attributes->class('group overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition-all duration-300 hover:shadow-xl hover:-translate-y-1') }}>
    <div class="relative overflow-hidden">
        @if (!empty($ingredient['image']))
            <img src="{{ $ingredient['image'] }}" alt="{{ $ingredient['name'] }}"
                 class="h-48 w-full object-cover transition-transform duration-300 group-hover:scale-110">
            <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
        @else
            {{-- placeholder voor images --}}
            <div class="h-48 w-full bg-gradient-to-br from-green-50 to-green-100"></div>
        @endif
    </div>

    <div class="p-5">
        <h3 class="text-xl font-bold text-gray-900 line-clamp-2 leading-tight">{{ $ingredient['name'] }}</h3>
        <p class="mt-1 text-sm font-medium text-green-600">{{ $ingredient['brand'] }}</p>
        <div class="mt-3 flex items-center gap-2 flex-wrap">
            @if (!empty($ingredient['category']))
                <span
                    class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-700">
                    {{ $ingredient['category'] }}
                </span>
            @endif
            @if (!empty($ingredient['nova']))
                <span
                    class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-800">
                    Nova {{ $ingredient['nova'] }}
                </span>
            @endif
        </div>
        <div class="mt-4 space-y-2 border-t border-gray-100 pt-3">
            <p class="text-sm font-semibold text-gray-900">
                {{ $ingredient['kcal'] }} <span class="text-xs font-normal text-gray-500">kcal per 100g</span>
            </p>
            <div class="flex items-center gap-3 text-xs text-gray-600">
                <span class="flex items-center gap-1">
                    <span class="font-medium text-gray-900">E</span> {{ $ingredient['protein'] }}g
                </span>
                <span class="text-gray-300">•</span>
                <span class="flex items-center gap-1">
                    <span class="font-medium text-gray-900">K</span> {{ $ingredient['carbs'] }}g
                </span>
                <span class="text-gray-300">•</span>
                <span class="flex items-center gap-1">
                    <span class="font-medium text-gray-900">V</span> {{ $ingredient['fat'] }}g
                </span>
            </div>
        </div>
        <div class="mt-5 space-y-2">
            <button type="button"
                    onclick="Livewire.dispatch('ingredient-added', { ingredient: @js(\Illuminate\Support\Arr::only($ingredient, ['code', 'name', 'brand', 'image', 'kcal', 'protein', 'carbs', 'fat'])) })"
                    class="w-full cursor-pointer rounded-lg bg-green-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-green-800 hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2 active:scale-95">
                Toevoegen
            </button>
            <a href="{{ route('ingredients.details', ['id' => $ingredient['code']]) }}"
               class="block w-full cursor-pointer rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 text-center transition-all hover:bg-gray-50 hover:border-gray-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-500 focus-visible:ring-offset-2 active:scale-95">
                Productdetails bekijken
            </a>
        </div>
    </div>
</article>
