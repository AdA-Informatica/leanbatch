@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="mx-auto max-w-7xl space-y-16 px-4 py-10 sm:px-6 lg:px-8 lg:py-16">

        {{-- hero --}}
        <section class="grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
            <div>
                <p class="text-sm font-medium text-green-700">
                    {{ ucfirst(now()->locale('nl')->translatedFormat('l j F')) }}
                </p>
                <h1 class="mt-3 text-4xl font-semibold tracking-tight text-gray-900 sm:text-5xl">
                    @if (now('Europe/Amsterdam')->hour < 12)
                        Goedemorgen,
                    @elseif (now('Europe/Amsterdam')->hour < 18)
                        Goedemiddag,
                    @else
                        Goedenavond,
                    @endif
                    {{ auth()->user()->first_name }}
                </h1>
                <p class="mt-4 max-w-md text-lg text-gray-600">
                    {{ $quote }}
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('weekly-menu') }}"
                       class="rounded-lg bg-green-700 px-5 py-3 text-sm font-semibold text-white hover:bg-green-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2">
                        Weekmenu plannen
                    </a>
                    <a href="{{ route('recipes') }}"
                       class="rounded-lg border border-gray-300 bg-white px-5 py-3 text-sm font-semibold text-gray-800 hover:bg-gray-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2">
                        Recepten bekijken
                    </a>
                </div>
            </div>

            <x-prep-day-card :prep-day="$prepDay"/>
        </section>

        {{-- deze week --}}
        <section>
            <div class="mb-6 flex items-center justify-between">
                <h2 class="text-xl font-semibold text-gray-900">Jouw recepten</h2>
                <a href="{{ route('recipes') }}" class="text-sm font-semibold text-green-700 hover:text-green-800">Bekijk alles</a>
            </div>
            @if ($recipes->isEmpty())
                <p class="text-sm text-gray-500">Je hebt nog geen recepten toegevoegd.</p>
                <a href="{{ route('recipes') }}" class="text-green-700 hover:text-green-800 text-sm">Maak er een paar</a>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($recipes as $recipe)
                        <x-recipes-card :recipe="$recipe"/>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
