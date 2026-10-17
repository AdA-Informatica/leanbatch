@props(['recipe'])

<section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
    @if ($recipe['cover'])
        <img
            src="{{ $recipe['cover'] }}"
            alt="{{ $recipe['title'] }}"
            loading="lazy"
            class="h-44 w-full object-cover"
        >
    @else
        <div class="flex h-44 items-center justify-center bg-green-50 text-green-700">
            Geen afbeelding beschikbaar
        </div>
    @endif

    <div class="space-y-3 p-5">
        <div class="flex items-start justify-between gap-3">
            <h3 class="text-lg font-semibold text-gray-900">
                {{ $recipe['title'] }}
            </h3>

            <span class="shrink-0 rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-800">
                {{ $recipe['score'] }}%
            </span>
        </div>

        <p class="text-sm text-gray-600">
            {{ $recipe['count'] }} ingrediënten
        </p>

        @if ($recipe['preview'] !== '')
            <p class="text-sm leading-6 text-gray-500">
                {{ $recipe['preview'] }}@if ($recipe['extra'] > 0), +{{ $recipe['extra'] }}@endif
            </p>
        @endif

        @if ($recipe['tags'] !== [])
            <div class="flex flex-wrap gap-2">
                @foreach ($recipe['tags'] as $tag)
                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs text-gray-700">
                        {{ $tag }}
                    </span>
                @endforeach
            </div>
        @endif
    </div>
</section>
