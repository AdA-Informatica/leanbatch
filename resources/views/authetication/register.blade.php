@extends('empty-template')

@section('title')
    Registreren
@endsection

@section('content')
    <main class="flex h-lvh w-lvw overflow-hidden">

        <section
            class="w-1/2 h-full overflow-hidden max-[700px]:hidden bg-linear-to-tr from-green-50 to-green-100 border-r-green-400 border-r flex flex-col justify-between p-10">

            <div class="flex items-center gap-4">
                <div class="bg-green-400 rounded-2xl p-4 w-12.5 h-12.5 flex justify-center items-center">
                    <i class="bi bi-leaf-fill text-2xl text-white"></i>
                </div>

                <p class="font-bold text-2xl">LeanBatch</p>
            </div>

            <div class="flex flex-col gap-4">

                <div
                    class="bg-white rounded-full w-fit border-green-300 border py-1 px-4 text-green-500 flex items-center">
                    <i class="bi bi-bullseye mr-3"></i>
                    Jouw slimme mealprep assistent
                </div>

                <h2 class="text-4xl font-bold leading-tight text-gray-950">
                    Slimmer
                    <br>
                    mealpreppen.
                    <br>
                    <span class="text-green-500">Simpeler leven.</span>
                </h2>

                <h2 class="text-gray-500 w-3/4">
                    LeanBatch leert van jou keuzes en helpt je met het plannen van je maaltijden.
                </h2>

                <div class="min-[1100px]:block hidden relative m-0 min-[1200px]:m-5 min-[1600px]:m-10 min-h-75">

                    <div class="absolute bg-green-200 border border-green-300 rounded-3xl w-8/12 p-5">

                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-green-500 font-bold uppercase mb-2">Vandaag</p>
                                <p class="font-bold">Pokébowl Zalm</p>
                            </div>

                            <div class="bg-green-300 rounded-full w-9 flex items-center justify-center aspect-square">
                                <i class="bi bi-fork-knife text-2xl text-green-500"></i>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-3 mt-7">
                            <div class="bg-white rounded-2xl flex flex-col justify-between p-4">
                                <p class="font-bold mb-3">25g</p>
                                <p>Eiwit</p>
                            </div>
                            <div class="bg-white rounded-2xl flex flex-col justify-between p-4">
                                <p class="font-bold mb-3">10g</p>
                                <p>Vet</p>
                            </div>
                            <div class="bg-white rounded-2xl flex flex-col justify-between p-4">
                                <p class="font-bold mb-3">100g</p>
                                <p class="text-ellipsis">Koolhydraten</p>
                            </div>
                        </div>

                    </div>

                    <div class="absolute top-40 left-60 bg-white border border-green-300 rounded-3xl w-6/12 p-5">

                        <div class="flex items-center gap-4">

                            <div class="bg-green-100 rounded-full h-12 w-12 flex justify-center items-center p-3">
                                <i class="bi bi-basket text-green-400 text-[1.2rem] font-bold"></i>
                            </div>

                            <div class="flex flex-col gap-1">
                                <p class="font-bold text-[1.1rem]">Boodschappen</p>
                                <p class="text-gray-500 text-[.9rem]">2 van 3 in huis</p>
                            </div>

                        </div>

                        <label class="flex items-center gap-2 mt-5">
                            <input type="checkbox" class="accent-green-400 w-5 h-5" checked disabled>
                            Witte rijst
                        </label>
                        <label class="flex items-center gap-2 mt-3">
                            <input type="checkbox" class="accent-green-400 w-5 h-5" checked disabled>
                            Edamame bonen
                        </label>
                        <label class="flex items-center gap-2 mt-3">
                            <input type="checkbox" class="accent-green-400 w-5 h-5" disabled>
                            Sojasaus
                        </label>

                    </div>

                </div>

            </div>

            <p class="text-gray-500">{{ date('Y') }} &copy; LeanBatch - Door projectteam Back to the Feature</p>

        </section>

        <section class="w-1/2 max-[700px]:w-full h-full overflow-y-auto flex">

            <div class="w-3/5 max-[700px]:w-4/5 m-auto py-10">
                <p class="text-green-600 font-bold">Welkom bij LeanBatch</p>
                <h1 class="font-bold text-4xl my-2">Maak een account aan</h1>
                <p class="text-gray-500 text-sm">Vul je gegevens in en begin met slimmer je week voorbereiden.</p>

                <form action="/register" method="POST" class="mt-8 flex flex-col gap-8">

                    @csrf

                    {{-- Naam --}}
                    <div class="flex flex-col gap-4">
                        <div class="flex items-center gap-3">
                            <div class="bg-green-100 rounded-full w-9 h-9 flex items-center justify-center">
                                <i class="bi bi-person text-green-500"></i>
                            </div>
                            <h2 class="font-bold text-lg">Naam</h2>
                            <div class="flex-1 border-t border-gray-200"></div>
                        </div>

                        <div class="grid grid-cols-3 gap-4">
                            <div class="col-span-2">
                                <label for="form-first_name">
                                    Voornaam
                                    <span class="text-green-500">*</span>
                                </label>
                                <input type="text" name="first_name" id="form-first_name"
                                       value="{{ old('first_name') }}"
                                       class="border border-gray-300 rounded-2xl p-3 w-full mt-2" required
                                       placeholder="Voornaam">
                                @error('first_name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-span-1">
                                <label for="form-insertion">Tussenvoegsel</label>
                                <input type="text" name="insertion" id="form-insertion" value="{{ old('insertion') }}"
                                       class="border border-gray-300 rounded-2xl p-3 w-full mt-2" placeholder="van der">
                                @error('insertion')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="w-full">
                            <label for="form-last_name">
                                Achternaam
                                <span class="text-green-500">*</span>
                            </label>
                            <input type="text" name="last_name" id="form-last_name" value="{{ old('last_name') }}"
                                   class="border border-gray-300 rounded-2xl p-3 w-full mt-2" required
                                   placeholder="Achternaam">
                            @error('last_name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Persoonlijke gegevens --}}
                    <div class="flex flex-col gap-4">
                        <div class="flex items-center gap-3">
                            <div class="bg-green-100 rounded-full w-9 h-9 flex items-center justify-center">
                                <i class="bi bi-calendar-heart text-green-500"></i>
                            </div>
                            <h2 class="font-bold text-lg">Persoonlijke gegevens</h2>
                            <div class="flex-1 border-t border-gray-200"></div>
                        </div>

                        <div class="w-full">
                            <label for="form-date-of-birth">
                                Geboortedatum
                                <span class="text-green-500">*</span>
                            </label>
                            <input type="date" name="date_of_birth" id="form-date-of-birth"
                                   value="{{ old('date_of_birth') }}" max="{{ date('Y-m-d') }}"
                                   class="border border-gray-300 rounded-2xl p-3 w-full mt-2" required>
                            @error('date_of_birth')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="w-full">
                            <label for="form-email">
                                E-mailadres
                                <span class="text-green-500">*</span>
                            </label>
                            <input type="email" name="email" id="form-email" value="{{ old('email') }}"
                                   class="border border-gray-300 rounded-2xl p-3 w-full mt-2" required
                                   placeholder="naam@voorbeeld.nl">
                            @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Prepdag voorkeur --}}
                    <div class="flex flex-col gap-4">
                        <div class="flex items-center gap-3">
                            <div class="bg-green-100 rounded-full w-9 h-9 flex items-center justify-center">
                                <i class="bi bi-calendar-date text-green-500"></i>
                            </div>
                            <h2 class="font-bold text-lg">Prepdag voorkeur</h2>
                            <div class="flex-1 border-t border-gray-200"></div>
                        </div>

                        <div class="w-full">
                            <label for="form-mealprep-day">
                                Welke dag wil je gaan mealpreppen?
                                <span class="text-green-500">*</span>
                            </label>
                            <div class="relative mt-2">
                                <select
                                    class="w-full appearance-none rounded-2xl border border-gray-300 py-3 pl-4 pr-12"
                                    name="prep_day"
                                    id="form-mealprep-day"
                                    required
                                >
                                    <option value="monday">Maandag</option>
                                    <option value="tuesday">Dinsdag</option>
                                    <option value="wednesday">Woensdag</option>
                                    <option value="thursday">Donderdag</option>
                                    <option value="friday">Vrijdag</option>
                                    <option value="saturday">Zaterdag</option>
                                    <option value="sunday" selected>Zondag</option>
                                </select>
                                <i class="bi bi-chevron-down pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-gray-500"></i>
                            </div>
                            @error('prep_day')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Smaakprofiel --}}
                    <div class="flex flex-col gap-4">
                        <div class="flex items-center gap-3">
                            <div class="bg-green-100 rounded-full w-9 h-9 flex items-center justify-center">
                                <i class="bi bi-heart text-green-500"></i>
                            </div>
                            <h2 class="font-bold text-lg">Smaakprofiel</h2>
                            <div class="flex-1 border-t border-gray-200"></div>
                        </div>

                        <p class="text-gray-500 text-sm">
                            Optioneel. Hiermee krijg je meteen aanbevelingen, ook zonder eigen recepten.
                        </p>

                        {{-- Dieet --}}
                        <fieldset class="flex flex-col gap-3">
                            <legend>Dieet</legend>

                            <div class="flex flex-wrap gap-2 mt-2">
                                <label class="relative cursor-pointer">
                                    <input
                                        type="radio"
                                        name="diet"
                                        value=""
                                        class="peer sr-only"
                                        @checked(! old('diet'))
                                    >
                                    <span class="
                                        inline-flex items-center rounded-full border border-gray-300 px-4 py-2 text-sm transition
                                        hover:border-green-700
                                        peer-checked:border-green-700 peer-checked:bg-green-700 peer-checked:text-white
                                        peer-focus-visible:ring-2 peer-focus-visible:ring-green-300
                                    ">
                                        Geen voorkeur
                                    </span>
                                </label>

                                @foreach ($diets as $value => $label)
                                    <label class="relative cursor-pointer">
                                        <input
                                            type="radio"
                                            name="diet"
                                            value="{{ $value }}"
                                            class="peer sr-only"
                                            @checked(old('diet') === $value)
                                        >
                                        <span class="
                                            inline-flex items-center rounded-full border border-gray-300 px-4 py-2 text-sm transition
                                            hover:border-green-700
                                            peer-checked:border-green-700 peer-checked:bg-green-700 peer-checked:text-white
                                            peer-focus-visible:ring-2 peer-focus-visible:ring-green-300
                                        ">
                                            {{ $label }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>

                            @error('diet')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </fieldset>

                        {{-- Voorkeuren --}}
                        @if ($tags->isNotEmpty())
                            <fieldset class="flex flex-col gap-3">
                                <legend>Tags voorkeuren</legend>

                                <div class="flex flex-wrap gap-2 mt-2">
                                    @foreach ($tags as $tag)
                                        <label class="relative cursor-pointer">
                                            <input
                                                type="checkbox"
                                                name="preferences[]"
                                                value="{{ $tag }}"
                                                class="peer sr-only"
                                                @checked(in_array($tag, old('preferences', []), true))
                                            >
                                            <span class="
                                                inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm transition
                                                hover:border-green-700
                                                peer-checked:border-green-700 peer-checked:bg-green-50 peer-checked:text-green-700
                                                peer-focus-visible:ring-2 peer-focus-visible:ring-green-300
                                            ">
                                                <i class="bi bi-plus-lg text-xs"></i>
                                                {{ ucfirst($tag) }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>

                                @error('preferences')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </fieldset>
                        @endif
                    </div>

                    {{-- Inloggegevens --}}
                    <div class="flex flex-col gap-4">
                        <div class="flex items-center gap-3">
                            <div class="bg-green-100 rounded-full w-9 h-9 flex items-center justify-center">
                                <i class="bi bi-shield-lock text-green-500"></i>
                            </div>
                            <h2 class="font-bold text-lg">Inloggegevens</h2>
                            <div class="flex-1 border-t border-gray-200"></div>
                        </div>

                        <div class="w-full">
                            <label for="form-username">
                                Gebruikersnaam
                                <span class="text-green-500">*</span>
                            </label>
                            <input type="text" name="username" id="form-username" value="{{ old('username') }}"
                                   class="border border-gray-300 rounded-2xl p-3 w-full mt-2" required
                                   placeholder="Gebruikersnaam">
                            @error('username')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="w-full">
                            <label for="form-password">
                                Wachtwoord
                                <span class="text-green-500">*</span>
                            </label>
                            <input type="password" name="password" id="form-password"
                                   class="border border-gray-300 rounded-2xl p-3 w-full mt-2" required
                                   placeholder="Wachtwoord">
                            @error('password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <button
                        class="w-full rounded-2xl bg-green-600 text-white p-4 font-semibold cursor-pointer hover:opacity-90">
                        Registreren
                    </button>

                </form>

                <p class="text-center mt-6">
                    Al een account?
                    <a href="{{ route('login') }}" class="text-green-600 font-semibold hover:underline">Inloggen</a>
                </p>
            </div>

        </section>

    </main>
@endsection
