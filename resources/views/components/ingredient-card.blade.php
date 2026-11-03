@props(['ingredient'])

<section {{ $attributes->class('group relative overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl') }}>
    @if (!empty($ingredient['image']))
        <div class="relative h-48 w-full overflow-hidden" data-image-wrapper>
            <div class="absolute inset-0 bg-gray-200 motion-safe:animate-pulse" data-image-pulse aria-hidden="true"></div>

            <div class="absolute inset-0 hidden items-center justify-center bg-green-50 text-sm text-green-700" data-image-fallback>
                Geen afbeelding beschikbaar
            </div>

            <img src="{{ $ingredient['image'] }}" alt="{{ $ingredient['name'] }}"
                 loading="lazy"
                 data-image
                 class="relative h-48 w-full object-cover opacity-0 transition duration-300 group-hover:scale-110">
            <div class="pointer-events-none absolute inset-0 bg-linear-to-t from-black/20 to-transparent"></div>
        </div>
    @else
        <div class="flex h-48 w-full items-center justify-center bg-green-50 text-sm text-green-700">
            Geen afbeelding beschikbaar
        </div>
    @endif

    <button type="button"
            onclick="Livewire.dispatch('ingredient-added', { ingredient: @js(\Illuminate\Support\Arr::only($ingredient, ['code', 'name', 'brand', 'image', 'kcal', 'protein', 'carbs', 'fat'])) })"
            aria-label="{{ $ingredient['name'] }} toevoegen"
            title="Toevoegen"
            class="absolute right-3 top-3 flex size-10 cursor-pointer items-center justify-center rounded-full bg-green-700 text-white shadow-md transition hover:scale-105 hover:bg-green-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5" aria-hidden="true">
            <path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z" />
        </svg>
    </button>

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
        <div class="mt-3">
            <x-prep-score :ingredient="$ingredient"/>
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
        <div class="mt-5">
           <a href="{{ route('ingredients.details', array_merge(['id' => $ingredient['code']], request()->only(['search', 'brand', 'nova_group', 'has_image']))) }}"
               class="block w-full cursor-pointer rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 text-center transition-all hover:bg-gray-50 hover:border-gray-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-500 focus-visible:ring-offset-2 active:scale-95">
                Productdetails bekijken
            </a>
        </div>
    </div>
</section>
