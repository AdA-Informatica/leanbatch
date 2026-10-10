@extends('layouts.app')

@section('title', 'Profiel')

@section('content')

<div class="mx-auto max-w-3xl space-y-8 px-4 py-10 sm:px-6 lg:px-8 lg:py-14">

    {{-- Profiel header --}}
    <section class="text-center">
        <div class="mx-auto mb-4 flex h-24 w-24 items-center justify-center rounded-full bg-green-100 text-3xl font-bold text-green-800 shadow-sm ring-4 ring-green-50">
            {{ strtoupper(substr(auth()->user()->getFullName() ?? 'G', 0, 1)) }}
        </div>
        <p class="mb-1 text-sm font-semibold tracking-wide text-green-700">JOUW PROFIEL</p>
        <h1 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
            {{ auth()->user()->getFullName() ?? 'Gebruiker' }}
        </h1>
    </section>


    {{-- Profiel informatie --}}
    <section class="space-y-3">

        {{-- Voedingsbehoefte --}}
        <details class="group overflow-hidden rounded-2xl border border-green-100 bg-white shadow-sm open:border-green-200 open:shadow-md">

            <summary class="flex cursor-pointer list-none items-center justify-between p-5 transition hover:bg-green-50/50">

                <div class="flex items-center gap-4">

                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-100">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5 text-green-700"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>

                    <div>
                        <p class="font-medium text-gray-900">
                            Voedingsbehoefte
                        </p>

                        <p class="text-sm text-gray-500">
                            Dagelijkse richtlijnen voor mannen en vrouwen
                        </p>
                    </div>

                </div>

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-5 w-5 text-green-600 transition group-open:rotate-90"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M9 5l7 7-7 7"/>
                </svg>

            </summary>


            <div class="border-t border-green-50 px-5 pb-5 pt-4">

                <p class="mb-5 text-sm leading-6 text-gray-600">
                    De dagelijkse voedingsbehoefte kan verschillen per persoon.
                    Hieronder staan algemene richtlijnen voor mannen en vrouwen.
                    De persoonlijke behoefte kan daarnaast afhangen van onder andere
                    leeftijd, lengte, gewicht en activiteit.
                </p>


                <div class="grid gap-4 sm:grid-cols-2">

                    {{-- Man --}}
                    <div class="rounded-xl border border-green-100 bg-green-50/70 p-4">

                        <p class="mb-4 font-semibold text-gray-900">
                            Man
                        </p>

                        <div class="space-y-3">

                            {{-- Calorieën --}}
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">
                                    Calorieën
                                </span>

                                <span class="font-semibold text-gray-900">
                                    2.500 kcal
                                </span>
                            </div>

                            {{-- Eiwitten --}}
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">
                                    Eiwitten
                                </span>

                                <span class="font-semibold text-gray-900">
                                    60 g
                                </span>
                            </div>

                            {{-- Koolhydraten --}}
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">
                                    Koolhydraten
                                </span>

                                <span class="font-semibold text-gray-900">
                                    300 g
                                </span>
                            </div>

                            {{-- Vetten --}}
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">
                                    Vetten
                                </span>

                                <span class="font-semibold text-gray-900">
                                    80 g
                                </span>
                            </div>

                        </div>

                    </div>


                    {{-- Vrouw --}}
                    <div class="rounded-xl border border-green-100 bg-green-50/70 p-4">

                        <p class="mb-4 font-semibold text-gray-900">
                            Vrouw
                        </p>

                        <div class="space-y-3">

                            {{-- Calorieën --}}
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">
                                    Calorieën
                                </span>

                                <span class="font-semibold text-gray-900">
                                    2.000 kcal
                                </span>
                            </div>

                            {{-- Eiwitten --}}
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">
                                    Eiwitten
                                </span>

                                <span class="font-semibold text-gray-900">
                                    50 g
                                </span>
                            </div>

                            {{-- Koolhydraten --}}
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">
                                    Koolhydraten
                                </span>

                                <span class="font-semibold text-gray-900">
                                    250 g
                                </span>
                            </div>

                            {{-- Vetten --}}
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">
                                    Vetten
                                </span>

                                <span class="font-semibold text-gray-900">
                                    65 g
                                </span>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </details>


        {{-- Machine Learning --}}
        <details class="group overflow-hidden rounded-2xl border border-green-100 bg-white shadow-sm open:border-green-200 open:shadow-md">

            <summary class="flex cursor-pointer list-none items-center justify-between p-5 transition hover:bg-green-50/50">

                <div class="flex items-center gap-4">

                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-100">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5 text-green-700"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                    </div>

                    <div>
                        <p class="font-medium text-gray-900">
                            Wat ML over jou heeft geleerd
                        </p>

                        <p class="text-sm text-gray-500">
                            Inzichten op basis van jouw keuzes
                        </p>
                    </div>

                </div>

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-5 w-5 text-green-600 transition group-open:rotate-90"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M9 5l7 7-7 7"/>
                </svg>

            </summary>


            <div class="border-t border-green-50 px-5 pb-5 pt-4">

                <p class="mb-4 text-sm leading-6 text-gray-600">
                    Machine learning leert van de keuzes die je maakt in de app.
                    Wanneer het systeem een duidelijk patroon of iets opvallends
                    in jouw keuzes ontdekt, wordt dit hier weergegeven.
                </p>

                <div class="rounded-xl bg-green-50 px-4 py-4 text-sm text-gray-700">
                    Er zijn nog geen opvallende patronen gevonden.
                </div>

            </div>

        </details>

    </section>
{{-- Gegevens bewerken --}}
<a href="{{ route('profile.edit') }}"
   class="flex items-center justify-between rounded-2xl border border-green-100 bg-white p-5 shadow-sm transition hover:border-green-200 hover:bg-green-50/40">

    <div class="flex items-center gap-4">
        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-100">
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-5 w-5 text-green-700"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
            </svg>
        </div>

        <div>
            <p class="font-medium text-gray-900">Gegevens bewerken</p>
            <p class="text-sm text-gray-500">Naam, e-mail, gebruikersnaam en meer</p>
        </div>
    </div>

    <svg xmlns="http://www.w3.org/2000/svg"
         class="h-5 w-5 text-green-600"
         fill="none"
         viewBox="0 0 24 24"
         stroke="currentColor">
        <path stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M9 5l7 7-7 7"/>
    </svg>
</a>

    {{-- Wachtwoord wijzigen --}}
    <a href="{{ route('profile.password.edit') }}"
       class="flex items-center justify-between rounded-2xl border border-green-100 bg-white p-5 shadow-sm transition hover:border-green-200 hover:bg-green-50/40">

        <div class="flex items-center gap-4">

            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-100">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-5 w-5 text-green-700"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>

            <div>
                <p class="font-medium text-gray-900">
                    Wachtwoord wijzigen
                </p>

                <p class="text-sm text-gray-500">
                    Pas het wachtwoord van je account aan
                </p>
            </div>

        </div>

        <svg xmlns="http://www.w3.org/2000/svg"
             class="h-5 w-5 text-green-600"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor">
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M9 5l7 7-7 7"/>
        </svg>

    </a>


    {{-- Uitloggen --}}
    <form method="POST"
          action="{{ route('logout') }}"
          class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

        @csrf

        <button type="submit"
                class="flex w-full cursor-pointer items-center justify-between p-5 text-left transition hover:bg-red-50/40">

            <div class="flex items-center gap-4">

                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-red-50">
                    <svg class="h-5 w-5 text-red-600"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </div>

                <div>
                    <p class="font-medium text-gray-900">
                        Uitloggen
                    </p>

                    <p class="text-sm text-gray-500">
                        Uitloggen uit je account
                    </p>
                </div>

            </div>

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-5 w-5 text-gray-400"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M9 5l7 7-7 7"/>
            </svg>

        </button>

    </form>

</div>


{{-- Succesmelding --}}
@if (session('success'))

    <div id="success-toast"
         class="fixed right-5 top-5 z-50 rounded-xl bg-green-700 px-6 py-4 text-sm font-medium text-white shadow-lg">

        {{ session('success') }}

    </div>

    <script>
        setTimeout(() => {
            document.getElementById('success-toast')?.remove();
        }, 3000);
    </script>

@endif

@endsection
