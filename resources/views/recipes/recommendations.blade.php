@extends('layouts.app')

@section('title', 'Aanbevelingen')

@section('content')
    <main class="mx-auto max-w-7xl space-y-8 px-4 py-10 sm:px-6 lg:px-8">

        {{-- Eén header: kop, uitleg en knop bij elkaar. --}}
        <header>
            <h1 class="text-3xl font-bold text-gray-900">
                Aanbevolen recepten voor jou
            </h1>

            <div class="mt-2 max-w-2xl space-y-1 text-gray-600">
                <p>Gekozen op basis van overeenkomsten met jouw recepten.</p>
                <p>Er is een kans dat er een recept bij staat die je misschien niet lekker vindt.</p>
            </div>

            <form action="{{ route('recommendations.refresh') }}" method="POST" class="mt-5 flex items-center gap-3">
                @csrf
                <button
                    type="submit"
                    class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-full bg-green-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-green-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2"
                >
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 3a1 1 0 0 1 1 1v9.6l3.3-3.3a1 1 0 1 1 1.4 1.4l-5 5a1 1 0 0 1-1.4 0l-5-5a1 1 0 1 1 1.4-1.4L9 13.6V4a1 1 0 0 1 1-1Z" clip-rule="evenodd" />
                    </svg>
                    Aanbevelingen geven
                </button>

                {{-- tooltip over het geven van aanbevelingen --}}
                <div
                    class="relative"
                    x-data="{ open: false }"
                    @mouseenter="open = true"
                    @mouseleave="open = false"
                    @keydown.escape="open = false"
                    @click.outside="open = false"
                >
                    <button
                        type="button"
                        class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-full border border-gray-400 text-xs font-semibold text-gray-600 hover:bg-gray-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2"
                        aria-label="Informatie over het geven van aanbevelingen"
                        aria-describedby="refresh-tooltip"
                        @click="open = !open"
                        @focus="open = true"
                        @blur="open = false"
                    >
                        i
                    </button>

                    <div
                        id="refresh-tooltip"
                        role="tooltip"
                        x-show="open"
                        x-cloak
                        class="absolute left-1/2 top-full z-10 mt-2 w-64 -translate-x-1/2 space-y-2 rounded-lg border border-gray-200 bg-white p-3 text-sm text-gray-700 shadow-lg"
                    >
                        <p>Elke aanbeveling laat met een groene aanwijzing zien hoeveel overeenkomsten er zijn met je eigen recepten</p>
                    </div>
                </div>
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
                <p class="mx-auto mt-2 max-w-md text-gray-600">
                    Maak eerst een recept die je lekker vindt en klik daarna op "Aanbevelingen geven".
                </p>
            </section>
        @endforelse

    </main>
@endsection
