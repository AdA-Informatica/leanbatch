@extends('empty_template')

@section('title')
    Login
@endsection

@section('content')
    <main class="flex h-lvh w-lvw">

        <section class="w-1/2 max-[700px]:hidden bg-linear-to-tr from-green-50 to-green-100 border-r-green-400 border-r flex flex-col justify-between p-10">

            <div class="flex items-center gap-4">
                <div class="bg-green-400 rounded-2xl p-4 w-12.5 h-12.5 flex justify-center items-center">
                    <i class="bi bi-leaf-fill text-2xl text-white"></i>
                </div>

                <p class="font-bold text-2xl">LeanBatch</p>
            </div>

            <div class="flex flex-col gap-4">

                <div class="bg-white rounded-full w-fit border-green-300 border py-1 px-4 text-green-500 flex items-center">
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

        <section class="w-1/2 max-[700px]:w-full flex justify-center items-center">

            <div class="w-3/5">
                <p class="text-green-600 font-bold">Welkom terug</p>
                <h1 class="font-bold text-4xl my-2">Log in bij LeanBatch</h1>
                <p class="text-gray-500 text-sm">Pak je planning weer op en bereid je week slimmer voor.</p>

                <form action="/login" method="POST" class="mt-8">

                    @csrf

                    <div class="w-full">
                        <label for="form-username">
                            Gebruikersnaam
                            <span class="text-green-500">*</span>
                        </label>
                        <input type="text" name="username" id="form-username" value="{{ old('username') }}" class="border border-gray-300 rounded-2xl p-3 w-full mt-2" required placeholder="Gebruikersnaam">
                        @error('username')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="w-full mt-4">
                        <label for="form-password">
                            Wachtwoord
                            <span class="text-green-500">*</span>
                        </label>
                        <input type="password" name="password" id="form-password" class="border border-gray-300 rounded-2xl p-3 w-full mt-2" required placeholder="Wachtwoord">
                        @error('password')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button class="w-full rounded-2xl bg-green-600 text-white p-4 font-semibold mt-6 cursor-pointer hover:opacity-90">
                        Inloggen
                    </button>

                </form>

                <p class="text-center mt-6">
                    Nog geen account?
                    <a href="{{ route('register') }}" class="text-green-600 font-semibold hover:underline">Registreren</a>
                </p>
            </div>

        </section>

    </main>
@endsection
