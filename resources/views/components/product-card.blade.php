@props(['product'])

<article {{ $attributes->class('flex items-center gap-4 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm') }}>
    @if (!empty($product['image']))
        <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}"
             class="h-16 w-16 shrink-0 rounded-xl object-cover">
    @else
        {{-- placeholder voor images --}}
        <div class="h-16 w-16 shrink-0 rounded-xl bg-green-50"></div>
    @endif

    <div class="min-w-0 flex-1">
        <h3 class="font-semibold text-gray-900">{{ $product['name'] }}</h3>
        <p class="text-sm text-gray-500">{{ $product['tagline'] }}</p>
        <div class="mt-2 flex flex-wrap gap-2 text-xs font-semibold">
            <span
                class="rounded-full bg-green-100 px-2.5 py-1 text-green-800">Nutri-Score {{ $product['nutri_score'] }}</span>
            <span class="rounded-full bg-gray-100 px-2.5 py-1 text-gray-700">NOVA {{ $product['nova'] }}</span>
            <span class="rounded-full bg-green-50 px-2.5 py-1 text-green-800">Prep {{ $product['prep_score'] }}</span>
        </div>
    </div>
</article>
