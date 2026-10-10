
@extends('layouts.app')

@section('title', 'Gegevens bewerken')

@section('content')
<div class="min-h-screen bg-gray-50/70">

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12">


        <a href="{{ route('profile') }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 transition hover:text-green-700">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 19l-7-7 7-7"/>
            </svg>
            Terug naar profiel
        </a>


        <section class="relative mt-7 overflow-hidden rounded-3xl bg-gradient-to-br from-green-800 via-green-700 to-emerald-600 px-6 py-9 shadow-xl shadow-green-900/10 sm:px-10 sm:py-12 lg:px-12 lg:py-14">


            <div class="pointer-events-none absolute -right-16 -top-24 h-80 w-80 rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -right-4 -top-12 h-56 w-56 rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -bottom-28 right-1/4 h-64 w-64 rounded-full bg-lime-300/10 blur-3xl"></div>

            <div class="relative flex flex-col justify-between gap-8 md:flex-row md:items-center">

                <div class="max-w-2xl">
                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-semibold uppercase tracking-widest text-green-50">
                        <span class="h-2 w-2 rounded-full bg-lime-300"></span>
                        Jouw account
                    </div>

                    <h1 class="text-3xl font-bold tracking-tight text-white sm:text-4xl lg:text-5xl">
                        Alles begint bij jou.
                    </h1>

                    <p class="mt-4 max-w-xl text-sm leading-7 text-green-50/90 sm:text-base">
                        Houd je gegevens up-to-date en stem je meal prep af op jouw planning.
                        Zo blijft LeanBatch aansluiten op jouw dagelijkse routine.
                    </p>
                </div>

                <div class="flex h-24 w-24 shrink-0 items-center justify-center self-start rounded-3xl border border-white/20 bg-white/10 shadow-lg backdrop-blur-sm md:h-32 md:w-32 md:self-center">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-12 w-12 text-lime-200 md:h-16 md:w-16"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                    </svg>
                </div>

            </div>
        </section>


        <form action="{{ route('profile.update') }}" method="POST" class="mt-8">
            @csrf

            <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-3">

                {{-- Persoonlijke gegevens --}}
                <section class="overflow-hidden rounded-3xl border border-gray-200/80 bg-white shadow-sm lg:col-span-2">

                    <div class="border-b border-gray-100 px-6 py-6 sm:px-8">
                        <div class="flex items-center gap-4">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-green-50 text-green-700">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-lg font-bold text-gray-900">Persoonlijke gegevens</h2>
                                <p class="mt-1 text-sm text-gray-500">De gegevens die bij jouw account horen.</p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-x-6 gap-y-5 p-6 sm:grid-cols-2 sm:p-8">

                        <div>
                            <label for="first_name" class="mb-2 block text-sm font-semibold text-gray-700">
                                Voornaam
                            </label>
                            <input type="text" id="first_name" name="first_name" required
                                   value="{{ old('first_name', $user->first_name) }}"
                                   autocomplete="given-name"
                                   class="w-full rounded-xl border border-gray-200 bg-gray-50/50 px-4 py-3 text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-green-500 focus:bg-white focus:ring-4 focus:ring-green-500/10">
                            @error('first_name')
                                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="insertion" class="mb-2 block text-sm font-semibold text-gray-700">
                                Tussenvoegsel
                                <span class="font-normal text-gray-400">(optioneel)</span>
                            </label>
                            <input type="text" id="insertion" name="insertion"
                                   value="{{ old('insertion', $user->insertion) }}"
                                   autocomplete="additional-name"
                                   class="w-full rounded-xl border border-gray-200 bg-gray-50/50 px-4 py-3 text-gray-900 outline-none transition focus:border-green-500 focus:bg-white focus:ring-4 focus:ring-green-500/10">
                            @error('insertion')
                                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="last_name" class="mb-2 block text-sm font-semibold text-gray-700">
                                Achternaam
                            </label>
                            <input type="text" id="last_name" name="last_name" required
                                   value="{{ old('last_name', $user->last_name) }}"
                                   autocomplete="family-name"
                                   class="w-full rounded-xl border border-gray-200 bg-gray-50/50 px-4 py-3 text-gray-900 outline-none transition focus:border-green-500 focus:bg-white focus:ring-4 focus:ring-green-500/10">
                            @error('last_name')
                                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="date_of_birth" class="mb-2 block text-sm font-semibold text-gray-700">
                                Geboortedatum
                            </label>
                            <input type="date" id="date_of_birth" name="date_of_birth" required
                                   value="{{ old('date_of_birth', optional($user->date_of_birth)->format('Y-m-d') ?? $user->date_of_birth) }}"
                                   autocomplete="bday"
                                   class="w-full rounded-xl border border-gray-200 bg-gray-50/50 px-4 py-3 text-gray-900 outline-none transition focus:border-green-500 focus:bg-white focus:ring-4 focus:ring-green-500/10">
                            @error('date_of_birth')
                                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <div class="mb-2 flex items-center gap-2">
                                <label for="email" class="text-sm font-semibold text-gray-700">
                                    E-mailadres
                                </label>
                            </div>
                            <input type="email" id="email" name="email" required
                                   value="{{ old('email', $user->email) }}"
                                   autocomplete="email"
                                   class="w-full rounded-xl border border-gray-200 bg-gray-50/50 px-4 py-3 text-gray-900 outline-none transition focus:border-green-500 focus:bg-white focus:ring-4 focus:ring-green-500/10">
                            @error('email')
                                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="username" class="mb-2 block text-sm font-semibold text-gray-700">
                                Gebruikersnaam
                            </label>
                            <input type="text" id="username" name="username" required
                                   value="{{ old('username', $user->username) }}"
                                   autocomplete="username"
                                   class="w-full rounded-xl border border-gray-200 bg-gray-50/50 px-4 py-3 text-gray-900 outline-none transition focus:border-green-500 focus:bg-white focus:ring-4 focus:ring-green-500/10">
                            @error('username')
                                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </section>

                {{-- Rechterkolom --}}
                <div class="space-y-6">

                    {{-- Prepdag --}}
                    <section class="overflow-hidden rounded-3xl border border-green-100 bg-white shadow-sm">

                        <div class="bg-gradient-to-br from-green-50 to-emerald-50 px-6 py-6">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-green-700 text-white shadow-md shadow-green-900/10">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                          d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                                </svg>
                            </div>

                            <h2 class="mt-4 text-lg font-bold text-gray-900">Jouw prepdag</h2>
                            <p class="mt-2 text-sm leading-6 text-gray-600">
                                Kies de dag waarop je meestal je maaltijden voorbereidt.
                            </p>
                        </div>

                        <div class="p-6">
                            <label for="prep_day" class="mb-2 block text-sm font-semibold text-gray-700">
                                Vaste prepdag
                            </label>

                            <select id="prep_day" name="prep_day"
                                    class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-gray-900 outline-none transition focus:border-green-500 focus:ring-4 focus:ring-green-500/10">
                                <option value="">Kies een dag</option>
                                @foreach ([
                                    'monday' => 'Maandag',
                                    'tuesday' => 'Dinsdag',
                                    'wednesday' => 'Woensdag',
                                    'thursday' => 'Donderdag',
                                    'friday' => 'Vrijdag',
                                    'saturday' => 'Zaterdag',
                                    'sunday' => 'Zondag',
                                ] as $value => $day)
                                    <option value="{{ $value }}"
                                        @selected(old('prep_day', $user->prep_day ?? '') === $value)>
                                        {{ $day }}
                                    </option>
                                @endforeach
                            </select>

                            @error('prep_day')
                                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror

                            <div class="mt-4 flex gap-3 rounded-xl bg-green-50 p-3.5">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="mt-0.5 h-5 w-5 shrink-0 text-green-700"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 3.944a11.955 11.955 0 01-8.618 2.04A12.003 12.003 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.053-.382-3.016z"/>
                                </svg>
                                <p class="text-xs leading-5 text-green-800">
                                    Zo kun je jouw weekplanning beter afstemmen op je voorbereiding.
                                </p>
                            </div>
                        </div>
                    </section>

                    {{-- Accountkaart --}}
                    <section class="rounded-3xl border border-gray-200/80 bg-white p-6 shadow-sm">
                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gray-100 text-gray-600">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                          d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="font-bold text-gray-900">Jouw account</h2>
                                <p class="text-xs text-gray-500">Persoonlijke accountinstellingen</p>
                            </div>
                        </div>

                        <div class="mt-5 rounded-2xl bg-gray-50 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                Gebruikersnaam
                            </p>
                            <p class="mt-1 break-all font-semibold text-gray-800">
                                {{ $user->username }}
                            </p>
                        </div>

                        <p class="mt-4 text-sm leading-6 text-gray-500">
                            Controleer je gegevens voordat je de wijzigingen opslaat.
                        </p>

                        <a href="{{ route('profile') }}"
                           class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-green-700 transition hover:text-green-900">
                            Terug naar je profiel
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M5 12h14m-7-7l7 7-7 7"/>
                            </svg>
                        </a>
                    </section>

                </div>
            </div>

            {{-- Opslaan --}}
            <div class="mt-8 flex flex-col justify-between gap-4 rounded-3xl border border-gray-200/80 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:px-8">
                <div>
                    <p class="font-semibold text-gray-900">Klaar met aanpassen?</p>
                    <p class="mt-1 text-sm text-gray-500">
                        Sla je gegevens en prepdag op om de wijzigingen te bewaren.
                    </p>
                </div>

                <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-green-700 px-7 py-3.5 text-sm font-semibold text-white shadow-lg shadow-green-900/10 transition hover:-translate-y-0.5 hover:bg-green-800 sm:w-auto">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M5 13l4 4L19 7"/>
                    </svg>
                    Wijzigingen opslaan
                </button>
            </div>

        </form>

    </div>
</div>
@endsection
