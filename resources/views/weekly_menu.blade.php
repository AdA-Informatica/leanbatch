@extends('layouts.app')

@section('title', 'Weekmenu')

@section('content')
<div class="mx-auto max-w-5xl space-y-8 px-4 py-10 sm:px-6 lg:px-8 lg:py-14">

    @if (session('status'))
        <p class="rounded-xl bg-green-50 px-4 py-3 text-sm text-green-800">
            {{ session('status') }}
        </p>
    @endif

    @if (session('error'))
        <p class="rounded-xl bg-red-50 px-4 py-3 text-sm text-red-800">
            {{ session('error') }}
        </p>
    @endif

    @if ($errors->any())
        <div class="rounded-xl bg-red-50 px-4 py-3 text-sm text-red-800">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold tracking-wide text-green-700">MEAL PREP</p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
                Mijn weekmenu
            </h1>
            <p class="mt-2 text-sm text-gray-500">
                Plan je maaltijden rondom je prepdag.
            </p>
        </div>

        <div class="flex flex-col gap-3 sm:items-end">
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

            <form method="POST" action="{{ route('weekly-menu.clear') }}"
                  onsubmit="return confirm('Hele weekmenu wissen?');">
                @csrf
                <button type="submit"
                        class="rounded-xl border border-red-200 bg-white px-4 py-2 text-sm font-medium text-red-700 transition hover:bg-red-50">
                    Week wissen
                </button>
            </form>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @foreach ($days as $day)
            <section @class([
                'flex flex-col rounded-2xl border bg-white p-4 shadow-sm',
                'border-sky-400 ring-2 ring-sky-100' => $day['is_today'] ?? false,
                'border-green-300 ring-2 ring-green-100' => ($day['is_prep'] ?? false) && !($day['is_today'] ?? false),
                'border-gray-100' => !($day['is_prep'] ?? false) && !($day['is_today'] ?? false),
            ])>
                <div class="mb-3">
                    <h2 class="text-sm font-semibold text-gray-900">{{ $day['label'] }}</h2>
                    <div class="mt-1 flex flex-wrap gap-1">
                        @if ($day['is_today'] ?? false)
                            <span class="inline-block rounded-full bg-sky-100 px-2 py-0.5 text-[11px] font-medium text-sky-800">
                                Vandaag
                            </span>
                        @endif
                        @if ($day['is_prep'] ?? false)
                            <span class="inline-block rounded-full bg-green-100 px-2 py-0.5 text-[11px] font-medium text-green-800">
                                Prepdag
                            </span>
                        @endif
                    </div>
                </div>

                <div class="flex-1 space-y-2">
                    @forelse ($day['meals'] as $index => $meal)
                        <div class="rounded-xl border border-gray-100 bg-gray-50 px-3 py-2.5">
                            <div class="flex items-start justify-between gap-2">
                                <p class="truncate text-sm font-medium text-gray-900">{{ $meal['title'] }}</p>
                                <form method="POST" action="{{ route('weekly-menu.meals.remove') }}">
                                    @csrf
                                    <input type="hidden" name="day_key" value="{{ $day['key'] }}">
                                    <input type="hidden" name="meal_index" value="{{ $index }}">
                                    <button type="submit" class="text-xs text-gray-400 hover:text-red-600" title="Verwijderen">✕</button>
                                </form>
                            </div>

                            <div class="mt-2 flex items-center gap-2">
                                <form method="POST" action="{{ route('weekly-menu.meals.portions') }}">
                                    @csrf
                                    <input type="hidden" name="day_key" value="{{ $day['key'] }}">
                                    <input type="hidden" name="meal_index" value="{{ $index }}">
                                    <input type="hidden" name="delta" value="-1">
                                    <button type="submit"
                                            class="flex h-7 w-7 items-center justify-center rounded-lg border border-gray-200 bg-white text-sm text-gray-700 hover:bg-gray-100">−</button>
                                </form>

                                <span class="text-xs text-gray-600">
                                    {{ $meal['portions'] }} {{ (int) $meal['portions'] === 1 ? 'portie' : 'porties' }}
                                </span>

                                <form method="POST" action="{{ route('weekly-menu.meals.portions') }}">
                                    @csrf
                                    <input type="hidden" name="day_key" value="{{ $day['key'] }}">
                                    <input type="hidden" name="meal_index" value="{{ $index }}">
                                    <input type="hidden" name="delta" value="1">
                                    <button type="submit"
                                            class="flex h-7 w-7 items-center justify-center rounded-lg border border-gray-200 bg-white text-sm text-gray-700 hover:bg-gray-100">+</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="rounded-xl border border-dashed border-gray-200 px-3 py-6 text-center text-xs text-gray-400">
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

    {{-- Boodschappenlijst --}}
    <details class="group overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
        <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-5 py-4 sm:px-6">
            <div>
                <h2 class="text-sm font-semibold text-gray-900">Boodschappenlijst</h2>
                <p class="mt-0.5 text-sm text-gray-500">
                    @if ($shoppingList->isEmpty())
                        Plan eerst maaltijden om een lijst te maken
                    @else
                        {{ $shoppingList->count() }} {{ $shoppingList->count() === 1 ? 'product' : 'producten' }} samengevoegd uit je weekmenu
                    @endif
                </p>
            </div>
            <span class="text-gray-400 transition group-open:rotate-180">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19 9-7 7-7-7" />
                </svg>
            </span>
        </summary>

        <div class="border-t border-gray-100 px-5 py-4 sm:px-6">
            @if ($shoppingList->isEmpty())
                <p class="text-sm text-gray-500">
                    Er staan nog geen maaltijden in je weekmenu.
                </p>
            @else
                <ul class="divide-y divide-gray-100">
                    @foreach ($shoppingList as $item)
                        <li class="flex items-start justify-between gap-4 py-3">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-gray-900">{{ $item['name'] }}</p>
                                @if (!empty($item['brand']))
                                    <p class="mt-0.5 text-xs text-gray-500">{{ $item['brand'] }}</p>
                                @endif
                            </div>
                            <p class="shrink-0 text-sm font-semibold text-gray-800">
                                {{ $item['quantity'] }} {{ $item['unit'] }}
                            </p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </details>

    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm sm:p-6">
        <h2 class="text-sm font-semibold text-gray-900">Jouw recepten</h2>
        <p class="mt-1 text-sm text-gray-500">Recepten die je kunt inplannen via + Maaltijd.</p>

        @if ($recipes->isEmpty())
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
                <form method="POST" action="{{ route('weekly-menu.meals.add') }}">
                    @csrf
                    <input type="hidden" name="day_key" data-meal-day-key value="">
                    <input type="hidden" name="recipe_id" value="{{ $recipe['id'] }}">
                    <button type="submit"
                            class="flex w-full items-center justify-between rounded-xl border border-gray-100 bg-gray-50 px-4 py-3 text-left transition hover:border-green-200 hover:bg-green-50">
                        <span class="truncate text-sm font-medium text-gray-900">{{ $recipe['title'] }}</span>
                        <span class="shrink-0 text-xs text-gray-500">{{ $recipe['count'] ?? 0 }} ingr.</span>
                    </button>
                </form>
            @empty
                <p class="text-sm text-gray-500">Geen recepten beschikbaar.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
