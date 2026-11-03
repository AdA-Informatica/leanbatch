@extends('layouts.app')

@section('title', 'Scan details')

@section('content')
<div class="mx-auto max-w-3xl space-y-8 px-4 py-10 sm:px-6 lg:px-8 lg:py-14">

    <div>
        <a href="{{ route('scan.history') }}" class="text-sm font-medium text-gray-500 transition hover:text-gray-800">
            ← Terug naar geschiedenis
        </a>
    </div>

    <div class="rounded-3xl border border-green-100 bg-white p-6 shadow-sm sm:p-8">

        <div class="mb-6 flex items-center gap-4">
            @if ($scan->image)
                <img src="{{ $scan->image }}"
                     alt=""
                     class="h-20 w-20 rounded-xl object-contain bg-gray-50">
            @endif

            <div>
                <p class="text-xs font-bold tracking-wider text-green-700">GESCAND PRODUCT</p>
                <h1 class="text-xl font-bold text-gray-900 sm:text-2xl">
                    {{ $scan->name ?? 'Onbekend product' }}
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    {{ is_array($scan->brand) ? implode(', ', $scan->brand) : ($scan->brand ?? '') }}
                </p>
            </div>
        </div>

        <div class="rounded-xl bg-gray-50 p-4">
            <p class="text-sm text-gray-500">Barcode</p>
            <p class="mt-1 break-all font-semibold text-gray-900">{{ $scan->barcode }}</p>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="rounded-2xl border border-green-100 bg-green-50 p-5">
                <p class="text-sm font-medium text-gray-600">Eiwit per 100 gram</p>
                <p class="mt-2 text-2xl font-extrabold text-green-800">
                    {{ $scan->protein_per_100g !== null ? round($scan->protein_per_100g) . ' g' : 'Niet beschikbaar' }}
                </p>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-gray-50 p-5">
                <p class="text-sm font-medium text-gray-600">Eiwit per portie</p>
                <p class="mt-2 text-2xl font-extrabold text-gray-900">
                    {{ $scan->protein_per_serving !== null ? round($scan->protein_per_serving) . ' g' : 'Niet beschikbaar' }}
                </p>
                @if ($scan->serving_size)
                    <p class="mt-2 text-xs text-gray-500">Portiegrootte: {{ $scan->serving_size }}</p>
                @endif
            </div>

            <div class="rounded-2xl border border-orange-100 bg-orange-50 p-5 sm:col-span-2">
                <p class="text-sm font-medium text-gray-600">Calorieën per 100 g/ml</p>
                <p class="mt-2 text-2xl font-extrabold text-orange-800">
                    {{ $scan->calories_per_100g !== null ? round($scan->calories_per_100g) . ' kcal' : 'Niet beschikbaar' }}
                </p>
            </div>
        </div>

        @if (is_array($scan->alternative) && !empty($scan->alternative))
            @php
                $altName = $scan->alternative['name'] ?? 'Onbekend product';
                $altBrand = $scan->alternative['brand'] ?? '';
                if (is_array($altName)) {
                    $altName = implode(', ', $altName);
                }
                if (is_array($altBrand)) {
                    $altBrand = implode(', ', $altBrand);
                }
            @endphp
            <div class="mt-6 rounded-2xl border border-blue-100 bg-blue-50 p-5">
                <p class="text-xs font-bold tracking-wider text-blue-700">AANBEVOLEN ALTERNATIEF</p>
                <p class="mt-2 font-semibold text-gray-900">{{ $altName }}</p>
                <p class="mt-1 text-sm text-gray-500">{{ $altBrand }}</p>
                @if (isset($scan->alternative['calories_per_100g']))
                    <p class="mt-2 text-sm text-gray-600">
                        Calorieën per 100 g/ml:
                        <strong>{{ round($scan->alternative['calories_per_100g']) }} kcal</strong>
                    </p>
                @endif
                @if (isset($scan->alternative['calories_saved']))
                    <p class="mt-1 text-sm font-semibold text-green-700">
                        {{ round($scan->alternative['calories_saved']) }} kcal minder per 100 g/ml
                    </p>
                @endif
            </div>
        @else
            <p class="mt-6 rounded-xl bg-gray-50 p-4 text-sm text-gray-500">
                Geen alternatief opgeslagen voor deze scan.
            </p>
        @endif

        <p class="mt-6 text-xs text-gray-400">
           {{ $scan->created_at?->timezone('Europe/Amsterdam')->format('d-m-Y H:i') }}
        </p>
    </div>

</div>
@endsection
