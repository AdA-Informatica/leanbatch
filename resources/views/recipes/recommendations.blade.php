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

        @forelse ($sections as $section)
            <section class="space-y-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">
                        {{ $section['heading'] }}
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        De overeenkomst-score geeft aan hoeveel kenmerken het profiel en recept delen.
                        Er is misschien een kans dat je het recept niet lekker vindt.
                    </p>
                </div>

                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($section['recipes'] as $recipe)
                        <x-recommendation-card :recipe="$recipe" />
                    @endforeach
                </div>
            </section>
        @empty
            <section class="rounded-2xl border border-gray-200 bg-white p-8 text-center shadow-sm">
                <h2 class="text-xl font-semibold text-gray-900">
                    Nog geen aanbevelingen
                </h2>
                <p class="mt-2 text-gray-600">
                    Maak eerst een recept of kies voorkeuren in je smaakprofiel, dan kunnen we aanbevelingen geven.
                </p>
            </section>
        @endforelse

    </main>
@endsection
