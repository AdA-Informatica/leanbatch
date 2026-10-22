@extends('layouts.app')

@section('title', 'Weekmenu')

@section('content')
<div class="mx-auto max-w-5xl space-y-8 px-4 py-10 sm:px-6 lg:px-8 lg:py-14">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold tracking-wide text-green-700">MEAL PREP</p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                Mijn weekmenu
            </h1>
            <p class="mt-2 text-sm text-gray-500">
                Plan je maaltijden en kies op welke dag je prept.
            </p>
        </div>

        <div class="rounded-2xl border border-green-100 bg-green-50 px-4 py-3">
            <p class="text-xs font-medium text-green-700">Prepdag</p>
            <p class="mt-0.5 text-sm font-semibold text-gray-900">
                {{ $prepDayLabel ?? 'Nog niet ingesteld' }}
            </p>
            @if (!empty($prepDayDate))
                <p class="mt-0.5 text-xs text-gray-500">
                    Volgende: {{ $prepDayDate->format('d-m-Y') }}
                    @if (isset($daysLeft))
                        · over {{ $daysLeft }} {{ $daysLeft === 1 ? 'dag' : 'dagen' }}
                    @endif
                </p>
            @endif
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @foreach ($days as $day)
            <section @class([
                'flex flex-col rounded-2xl border bg-white p-4 shadow-sm',
                'border-green-300 ring-2 ring-green-100' => $day['is_prep'] ?? false,
                'border-gray-100' => !($day['is_prep'] ?? false),
            ])>
                <div class="mb-3">
                    <h2 class="text-sm font-semibold text-gray-900">{{ $day['label'] }}</h2>
                    @if ($day['is_prep'] ?? false)
                        <span class="mt-1 inline-block rounded-full bg-green-100 px-2 py-0.5 text-[11px] font-medium text-green-800">
                            Prepdag
                        </span>
                    @endif
                </div>

                <div class="flex-1 space-y-2" data-day-meals data-day-key="{{ $day['key'] }}">
                    @forelse ($day['meals'] as $meal)
                        <div class="rounded-xl border border-gray-100 bg-gray-50 px-3 py-2.5">
                            <p class="truncate text-sm font-medium text-gray-900">{{ $meal['title'] }}</p>
                            <p class="mt-0.5 text-xs text-gray-500">
                                {{ $meal['portions'] }} {{ $meal['portions'] === 1 ? 'portie' : 'porties' }}
                            </p>
                        </div>
                    @empty
                        <p data-empty class="rounded-xl border border-dashed border-gray-200 px-3 py-6 text-center text-xs text-gray-400">
                            Geen maaltijden
                        </p>
                    @endforelse
                </div>

                <button type="button"
                        data-add-meal
                        data-day-key="{{ $day['key'] }}"
                        data-day-label="{{ $day['label'] }}"
                        class="mt-3 w-full rounded-xl border border-green-200 bg-white px-3 py-2 text-sm font-medium text-green-700 transition hover:bg-green-50">
                    + Maaltijd
                </button>
            </section>
        @endforeach
    </div>

    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm sm:p-6">
        <h2 class="text-sm font-semibold text-gray-900">Jouw recepten</h2>
        <p class="mt-1 text-sm text-gray-500">Overzicht van recepten die je kunt inplannen.</p>

        @if (($recipes ?? collect())->isEmpty())
            <p class="mt-4 text-sm text-gray-500">
                Je hebt nog geen recepten.
                <a href="{{ route('recipes') }}" class="font-medium text-green-700 hover:text-green-800">Maak er een aan</a>
            </p>
        @else
            <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($recipes as $recipe)
                    <div class="rounded-xl border border-gray-100 bg-gray-50 p-3">
                        <p class="truncate text-sm font-medium text-gray-900">{{ $recipe['title'] }}</p>
                        <p class="mt-1 text-xs text-gray-500">{{ $recipe['count'] ?? 0 }} ingrediënten</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>

{{-- Modal recept kiezen --}}
<div id="meal-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-5 shadow-xl sm:p-6">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Maaltijd toevoegen</h3>
                <p id="meal-modal-day" class="mt-0.5 text-sm text-gray-500"></p>
            </div>
            <button type="button" id="meal-modal-close" class="rounded-lg px-2 py-1 text-sm text-gray-500 hover:bg-gray-100">
                Sluiten
            </button>
        </div>

        <div class="mt-4 max-h-72 space-y-2 overflow-y-auto">
            @forelse ($recipes as $recipe)
                <button type="button"
                        data-pick-recipe
                        data-recipe-id="{{ $recipe['id'] }}"
                        data-recipe-title="{{ $recipe['title'] }}"
                        class="flex w-full items-center justify-between rounded-xl border border-gray-100 bg-gray-50 px-4 py-3 text-left transition hover:border-green-200 hover:bg-green-50">
                    <span class="truncate text-sm font-medium text-gray-900">{{ $recipe['title'] }}</span>
                    <span class="shrink-0 text-xs text-gray-500">{{ $recipe['count'] ?? 0 }} ingr.</span>
                </button>
            @empty
                <p class="text-sm text-gray-500">Geen recepten beschikbaar.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
