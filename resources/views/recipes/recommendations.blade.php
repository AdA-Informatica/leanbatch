@extends('layouts.app')

@section('title', 'Aanbevelingen')

@section('content')
    <main class="mx-auto max-w-7xl space-y-8 px-4 py-10 sm:px-6 lg:px-8">

        {{-- Paginaheader met aanbevelingsknoppen. --}}
        <header
            class="relative"
            x-data="{ open: false }"
            @keydown.escape="open = false"
            @click.outside="open = false">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">

                <div class="max-w-2xl">
                    <h1 class="text-2xl font-bold text-gray-900">
                        Aanbevolen recepten voor jou
                    </h1>

                    {{-- Informatie-knop met tooltip eronder. --}}
                    <div
                        class="relative mt-3 inline-block"
                        @mouseenter="open = true"
                        @mouseleave="open = false">
                        <button
                            type="button"
                            class="inline-flex cursor-pointer items-center gap-2 text-sm font-semibold text-green-700 transition hover:text-green-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2"
                            aria-label="Informatie over het geven van aanbevelingen"
                            aria-describedby="refresh-tooltip"
                            @click="open = !open"
                            @focus="open = true">
                            <span class="flex h-5 w-5 items-center justify-center rounded-full border border-green-700 text-xs">i</span>
                            Hoe werkt dit?
                        </button>

                        <div
                            id="refresh-tooltip"
                            role="tooltip"
                            x-show="open"
                            x-cloak
                            class="absolute left-0 top-full z-10 mt-2 w-64 max-w-[calc(100vw-4rem)] rounded-2xl border border-gray-200 bg-white p-3 text-sm text-gray-700 shadow-lg">
                            <p>Elke aanbeveling laat met een groene aanwijzing zien hoeveel overeenkomsten er zijn met je eigen recepten.</p>
                        </div>
                    </div>
                </div>

                {{-- Knoppen: onder elkaar op telefoon, naast elkaar vanaf sm. --}}
                <div class="flex flex-col gap-3 sm:flex-row lg:shrink-0">
                    <form action="{{ route('recommendations.refresh') }}" method="POST">
                        @csrf

                        <button
                            type="submit"
                            class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-2xl bg-green-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-green-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2 sm:w-auto">
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10 3a1 1 0 0 1 1 1v9.6l3.3-3.3a1 1 0 1 1 1.4 1.4l-5 5a1 1 0 0 1-1.4 0l-5-5a1 1 0 1 1 1.4-1.4L9 13.6V4a1 1 0 0 1 1-1Z" clip-rule="evenodd" />
                            </svg>
                            Aanbevelingen geven
                        </button>
                    </form>

                    <form
                        action="{{ route('recommendations.events.reset') }}"
                        method="POST"
                        onsubmit="return confirm('Weet je zeker dat je je interactiegegevens wilt resetten?')">
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-2xl border border-red-700 bg-red-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:border-red-800 hover:bg-red-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600 focus-visible:ring-offset-2 sm:w-auto">
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M8 2.75A1.75 1.75 0 0 0 6.25 4.5v.25H4a.75.75 0 0 0 0 1.5h.75l.68 9.02A2.5 2.5 0 0 0 7.92 17.5h4.16a2.5 2.5 0 0 0 2.49-2.23l.68-9.02H16a.75.75 0 0 0 0-1.5h-2.25V4.5A1.75 1.75 0 0 0 12 2.75H8Zm4.25 2V4.5a.25.25 0 0 0-.25-.25H8a.25.25 0 0 0-.25.25v.25h4.5Zm-4 3a.75.75 0 0 1 .75.75v5a.75.75 0 0 1-1.5 0v-5a.75.75 0 0 1 .75-.75Zm3.5.75a.75.75 0 0 0-1.5 0v5a.75.75 0 0 0 1.5 0v-5Z" clip-rule="evenodd" />
                            </svg>
                            Reset interacties
                        </button>
                    </form>
                </div>

            </div>
        </header>

        {{-- Feedback na het opslaan. --}}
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

        @forelse ($sections as $section)
            <section class="space-y-4">
                @if ($section['heading'])
                    <h2 class="text-xl font-bold text-gray-900">
                        {{ $section['heading'] }}
                    </h2>
                @endif

                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($section['recipes'] as $recipe)
                        <x-recommendation-card :recipe="$recipe" />
                    @endforeach
                </div>
            </section>
        @empty
            <section class="rounded-2xl border border-dashed border-gray-300 bg-white p-10 text-center">
                <p class="text-lg font-semibold text-gray-900">
                    Nog geen aanbevelingen
                </p>
                <div class="mx-auto mt-2 max-w-md text-gray-600">
                    <p>Eerste aanbevelingen zijn op basis van je smaakprofiel</p>
                    <p>Niet gekozen?</p>
                    <a class="text-green-700 underline" href="{{route('recipes.create')}}">Maak eerst een recept aan</a>
                </div>
            </section>
        @endforelse

    </main>
@endsection
