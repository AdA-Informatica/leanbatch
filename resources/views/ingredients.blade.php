@extends('layouts.app')

@section('title', 'Ingrediënten')

@section('content')
    <div class="mx-auto max-w-7xl space-y-8 px-4 py-10 sm:px-6 lg:px-8 lg:py-16">
        @if (session('status'))
            <p class="rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800" role="status">
                {{ session('status') }}
            </p>
        @endif

        {{-- zoekenfunctie met knop om max requests te voorkomen --}}
        <section>
            <form id="search-form" method="GET" action="{{ route('ingredients') }}" class="flex max-w-lg gap-2" role="search">
                <div class="relative flex-1">
                    <label for="search" class="sr-only">Zoek ingrediënt</label>
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400"
                         xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd"
                              d="M9 3.5a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11ZM2 9a7 7 0 1 1 12.452 4.391l3.328 3.329a.75.75 0 1 1-1.06 1.06l-3.329-3.328A7 7 0 0 1 2 9Z"
                              clip-rule="evenodd"/>
                    </svg>
                    <input type="search" id="search" name="search" value="{{ $query }}" required
                           placeholder="Zoek ingrediënt, bijv. kipfilet"
                           class="w-full rounded-lg border border-gray-300 bg-white py-3 pl-10 pr-4 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-green-700">
                </div>

                <button id="search-button" type="submit"
                    @class([
                        'cursor-pointer',
                        'rounded-lg',
                        'bg-green-700',
                        'px-5',
                        'py-3',
                        'text-sm',
                        'font-semibold',
                        'text-white',
                        'hover:bg-green-800',
                        'focus:outline-none',
                        'focus-visible:ring-2',
                        'focus-visible:ring-green-700',
                        'focus-visible:ring-offset-2',
                        'disabled:cursor-not-allowed',
                        'disabled:opacity-60',
                    ])>
                    Zoeken
                </button>
            </form>
        </section>

        <section>
            <livewire:recipe-basket />
        </section>

        {{-- overzicht met kaarten --}}
        <section>
            <h1 class="mb-6 text-xl font-semibold text-gray-900">{{ $heading }}</h1>

            @if ($throttled)
                <p class="text-sm text-gray-500">
                    Er zijn op dit moment te veel zoekopdrachten. Probeer het over een minuut opnieuw.
                </p>
            @elseif (!$query)
                <p class="text-sm text-gray-500">
                    Nog geen zoekterm ingevuld.
                </p>
            @elseif ($ingredients->isEmpty())
                <p class="text-sm text-gray-500">
                    Geen ingrediënten gevonden. Probeer een andere zoekterm.
                </p>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($ingredients as $ingredient)
                        <x-ingredient-card :ingredient="$ingredient"/>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
