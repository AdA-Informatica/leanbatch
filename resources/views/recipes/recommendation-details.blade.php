@extends('layouts.app')

@section('title', $recipeDetails['title'])

@section('content')
    <main class="mx-auto max-w-6xl space-y-8 px-4 py-8 sm:px-6 sm:py-12 lg:px-8">

        <a
            href="{{ route('recommendations') }}"
            class="group inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-medium text-gray-600 shadow-sm ring-1 ring-gray-200 transition hover:text-gray-900 hover:ring-gray-300"
        >
            <svg class="h-4 w-4 transition group-hover:-translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Terug naar aanbevelingen
        </a>

        {{-- Receptafbeelding en informatie naast elkaar. --}}
        <header class="grid items-start gap-6 md:grid-cols-5 lg:gap-8">

            {{-- Afbeelding met zichtbaar groen verloop. --}}
            <div class="rounded-3xl bg-linear-to-br from-green-50 via-emerald-50 to-emerald-100 p-4 sm:p-6 md:col-span-2">
                <div class="mx-auto aspect-square max-w-sm overflow-hidden rounded-2xl bg-white/70 shadow-sm ring-1 ring-white/80">
                    @if ($recipeDetails['cover'])
                        <img
                            src="{{ $recipeDetails['cover'] }}"
                            alt="{{ $recipeDetails['title'] }}"
                            class="h-full w-full object-cover"
                        >
                    @else
                        <div class="flex h-full items-center justify-center text-green-800">
                            <div class="text-center">
                                <svg class="mx-auto h-14 w-14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.16-5.16a2.25 2.25 0 0 1 3.18 0l5.16 5.16m-1.5-1.5 1.41-1.41a2.25 2.25 0 0 1 3.18 0l2.25 2.25M3.75 19.5h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Z" />
                                </svg>
                                <p class="mt-3 text-sm font-medium">Geen afbeelding beschikbaar</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Receptinformatie en ingrediënten. --}}
            <section class="rounded-3xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8 md:col-span-3">
                <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-green-800">
                    Recept aanbeveling
                </span>

                <h1 class="mt-5 text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl lg:text-4xl">
                    {{ $recipeDetails['title'] }}
                </h1>

                @if (count($tags) > 0)
                    <div class="mt-5 flex flex-wrap gap-2">
                        @foreach ($tags as $tag)
                            <span class="rounded-full bg-gray-100 px-3 py-1 text-sm font-medium text-gray-700">
                                {{ $tag }}
                            </span>
                        @endforeach
                    </div>
                @endif

                <div class="mt-6 border-t border-gray-100 pt-5">
                    <div class="flex items-baseline justify-between gap-3">
                        <h2 class="text-lg font-bold text-gray-900">
                            Ingrediënten
                        </h2>

                        <span class="shrink-0 text-sm text-gray-500">
                            {{ $ingredientCount }}
                            {{ $ingredientCount === 1 ? 'ingrediënt' : 'ingrediënten' }}
                        </span>
                    </div>

                    @if (count($ingredients) > 0)
                        <ul class="mt-4 grid gap-2 sm:grid-cols-2">
                            @foreach ($ingredients as $ingredient)
                                <li class="flex items-start gap-2 rounded-xl bg-gray-50 p-3">
                                    <span
                                        class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-green-600"
                                        aria-hidden="true"
                                    ></span>

                                    <span class="text-sm leading-5 text-gray-700">
                                        {{ $ingredient }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-3 text-sm text-gray-500">
                            Geen ingrediënten beschikbaar.
                        </p>
                    @endif
                </div>
            </section>
        </header>

        {{-- Overeenkomsten met eigen recepten en gebruikte modelversie. --}}
        <section>
            <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wide text-green-700">
                        Waarom dit recept?
                    </p>
                    <h2 class="mt-1 text-2xl font-bold text-gray-900">
                        Overeenkomsten
                    </h2>
                </div>

                <p class="text-sm text-gray-500">
                    {{ $totalMatches }}
                    {{ $totalMatches === 1 ? 'overeenkomst' : 'overeenkomsten' }}
                    gevonden
                </p>
            </div>

            <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-50 text-green-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                            <circle cx="8" cy="7" r="2" fill="white" />
                            <circle cx="15" cy="12" r="2" fill="white" />
                            <circle cx="10" cy="17" r="2" fill="white" />
                        </svg>
                    </div>

                    <p class="mt-4 text-sm text-gray-500">Ingrediënten</p>
                    <p class="mt-1 text-3xl font-bold tabular-nums text-gray-900">
                        {{ $ingredientMatches }}
                    </p>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-50 text-green-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h10a4 4 0 0 1 0 8h-3l-4 4v-4H7a4 4 0 0 1 0-8Z" />
                        </svg>
                    </div>

                    <p class="mt-4 text-sm text-gray-500">Tags</p>
                    <p class="mt-1 text-3xl font-bold tabular-nums text-gray-900">
                        {{ $tagMatches }}
                    </p>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-50 text-green-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3 4.5 7v5c0 4.5 3.2 7.5 7.5 9 4.3-1.5 7.5-4.5 7.5-9V7L12 3Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4" />
                        </svg>
                    </div>

                    <p class="mt-4 text-sm text-gray-500">Modelversie</p>
                    <p class="mt-1 text-3xl font-bold text-gray-900">
                        {{ $modelVersion }}
                    </p>
                </div>
            </div>
        </section>
    </main>
@endsection
