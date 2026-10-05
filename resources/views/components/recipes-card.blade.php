@props(['recipe'])

@php
    $ingredients = collect($recipe->ingredients ?? []);
    $cover = $ingredients->pluck('image')->filter()->first();
    $totals = $recipe->totals;
    $hasPieces = $ingredients->contains('unit', 'stuk');
    $names = $ingredients->pluck('name')->take(3)->implode(', ');
    $more = $ingredients->count() - 3;
@endphp

<article {{ $attributes->class('overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm') }}>
    @if ($cover)
        <img src="{{ $cover }}" alt="{{ $recipe->title }}" class="h-40 w-full object-cover">
    @else
        {{-- placeholder voor images --}}
        <div class="h-40 w-full bg-green-50"></div>
    @endif

    <div class="p-4">
        <h3 class="mt-1 text-lg font-semibold text-gray-900">{{ $recipe->title }}</h3>
        <p class="text-sm font-semibold text-green-700">
            {{ $ingredients->count() }} {{ $ingredients->count() === 1 ? 'ingrediënt' : 'ingrediënten' }}
        </p>

        <p class="mt-2 text-sm text-gray-700">
            {{ $names }}@if ($more > 0) <span class="text-gray-500">+ {{ $more }} meer</span>@endif
        </p>

        <p class="mt-2 text-sm text-gray-500">
            {{ $totals['kcal'] }} kcal &middot; totaal
        </p>
        <p class="mt-1 text-xs text-gray-500">
            E {{ $totals['protein'] }} g &middot; K {{ $totals['carbs'] }} g &middot; V {{ $totals['fat'] }} g
            @if ($hasPieces) &middot; excl. stuks @endif
        </p>
    </div>
</article>
