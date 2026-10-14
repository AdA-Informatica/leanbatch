@props(['recipe'])

<article {{ $attributes->class('overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm') }}>
    @if (!empty($recipe['image']))
        <img src="{{ $recipe['image'] }}" alt="{{ $recipe['title'] }}" class="h-40 w-full object-cover">
    @else
        {{-- placeholder voor images --}}
        <div class="h-40 w-full bg-green-50"></div>
    @endif

    <div class="p-4">
        <p class="text-sm font-medium text-green-700">
            {{ ucfirst($recipe['date']->copy()->locale('nl')->translatedFormat('l')) }}
        </p>
        <h3 class="mt-1 text-lg font-semibold text-gray-900">{{ $recipe['title'] }}</h3>
        <p class="mt-2 text-sm text-gray-500">
            {{ $recipe['servings'] }} porties &middot; {{ $recipe['minutes'] }} min
        </p>
    </div>
</article>
