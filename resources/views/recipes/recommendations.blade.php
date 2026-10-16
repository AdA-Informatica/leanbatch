@extends('layouts.app')

@section('title', 'Aanbevelingen')

@section('content')
    <main class="mx-auto max-w-7xl space-y-8 px-4 py-10 sm:px-6 lg:px-8">

        {{-- Paginaheader en knop om aanbevelingen te geven. --}}
        <header class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-sm font-semibold tracking-wide text-green-700">
                    Persoonlijke maaltijdinspiratie
                </p>
                <h1 class="mt-1 text-3xl font-bold text-gray-900">
                    Aanbevelingen voor jou
                </h1>
                <p class="mt-2 text-gray-600">
                    Recepten geselecteerd op basis van overeenkomsten met jouw recepten.
                </p>
            </div>

            <form action="{{ route('recommendations.refresh') }}" method="POST">
                @csrf
                <button
                    type="submit"
                    class="cursor-pointer rounded-xl bg-green-700 px-5 py-3 font-semibold text-white transition hover:bg-green-800"
                >
                    Aanbevelingen geven
                </button>
            </form>
        </header>

        {{-- Toon feedback na het opslaan. --}}
        @if (session('status'))
            <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-green-800">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->has('recommendations'))
            <div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-4 text-red-800">
                {{ $errors->first('recommendations') }}
            </div>
        @endif

        @if ($items->isEmpty())
            <section class="rounded-2xl border border-gray-200 bg-white p-8 text-center shadow-sm">
                <h2 class="text-xl font-semibold text-gray-900">
                    Nog geen aanbevelingen
                </h2>
                <p class="mt-2 text-gray-600">
                    Maak eerst een recept of kies voorkeuren in je smaakprofiel, dan kunnen we aanbevelingen geven.
                </p>
            </section>
        @else
            @php
                $sections = [
                    'aanbeveling' => 'Aanbevolen recepten',
                    'suggestie' => 'Meer recepten om te proberen',
                ];
            @endphp

            @foreach ($sections as $type => $heading)
                @php
                    $sectionItems = $items->where('type', $type);
                @endphp

                @if ($sectionItems->isNotEmpty())
                    <section class="space-y-4">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">
                                {{ $heading }}
                            </h2>

                            <p class="mt-1 text-sm text-gray-500">
                                De overeenkomst-score geeft aan hoeveel kenmerken het profiel en recept delen.
                                Er is misschien een kans dat je het recept niet lekker vindt.
                            </p>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($sectionItems as $item)
                                @php
                                    $recipe = $item['recipe'];
                                    $ingredients = collect($recipe->ingredients ?? []);
                                    $image = $ingredients->pluck('image')->filter()->first();
                                    $ingredientNames = $ingredients
                                        ->pluck('name')
                                        ->filter()
                                        ->take(4)
                                        ->implode(', ');
                                @endphp

                                <article class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                                    @if ($image)
                                        <img
                                            src="{{ $image }}"
                                            alt="{{ $recipe->title }}"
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
                                                {{ $recipe->title }}
                                            </h3>

                                            <span class="shrink-0 rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-800">
                                                {{ number_format((float) ($item['score'] ?? 0), 1, ',', '.') }}%
                                            </span>
                                        </div>

                                        <p class="text-sm text-gray-600">
                                            {{ $ingredients->count() }} ingrediënten
                                        </p>

                                        @if ($ingredientNames !== '')
                                            <p class="text-sm leading-6 text-gray-500">
                                                {{ $ingredientNames }}
                                            </p>
                                        @endif

                                        @if (!empty($recipe->tags))
                                            <div class="flex flex-wrap gap-2">
                                                @foreach (array_slice($recipe->tags, 0, 3) as $tag)
                                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs text-gray-700">
                                                        {{ $tag }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endif
            @endforeach
        @endif

    </main>
@endsection
