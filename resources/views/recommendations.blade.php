@extends('layouts.app')

@section('title', 'Aanbevelingen')

@section('content')
    <main class="mx-auto max-w-7xl space-y-8 px-4 py-10 sm:px-6 lg:px-8">

        {{-- Paginaheader en knop om nieuwe aanbevelingen te berekenen. --}}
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
                    class="rounded-xl bg-green-600 px-5 py-3 font-semibold text-white transition hover:bg-green-700"
                >
                    Aanbevelingen berekenen
                </button>
            </form>
        </header>

        {{-- Toon feedback na het berekenen of opslaan. --}}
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

        {{-- Toon een melding wanneer er nog geen resultaten zijn. --}}
        @if ($items->isEmpty())
            <section class="rounded-2xl border border-gray-200 bg-white p-8 text-center shadow-sm">
                <h2 class="text-xl font-semibold text-gray-900">
                    Nog geen aanbevelingen
                </h2>

                <p class="mt-2 text-gray-600">
                    Klik op de knop hierboven om recepten te laten berekenen door de Python-recommender.
                </p>
            </section>
        @else
            {{-- Toon de aanbevolen recepten en aanvullende suggesties. --}}
            @foreach ($sections as $section)
                <section class="space-y-4">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">
                            {{ $section['heading'] }}
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            De match geeft aan hoe sterk de kenmerken van een recept overeenkomen met jouw smaakprofiel.
                            Het is geen voorspelling van hoe lekker je het recept vindt.
                        </p>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($section['items'] as $item)
                            <article class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                                @if ($item['image'])
                                    <img
                                        src="{{ $item['image'] }}"
                                        alt="{{ $item['recipe']->title }}"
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
                                            {{ $item['recipe']->title }}
                                        </h3>

                                        <span class="shrink-0 rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-800">
                                            {{ $item['match_label'] }}
                                        </span>
                                    </div>

                                    <p class="text-sm text-gray-600">
                                        {{ $item['ingredient_count'] }} ingrediënten
                                    </p>

                                    @if ($item['ingredient_names'] !== '')
                                        <p class="text-sm leading-6 text-gray-500">
                                            {{ $item['ingredient_names'] }}
                                        </p>
                                    @endif

                                    @if (!empty($item['tags']))
                                        <div class="flex flex-wrap gap-2">
                                            @foreach ($item['tags'] as $tag)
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
            @endforeach
        @endif

    </main>
@endsection
