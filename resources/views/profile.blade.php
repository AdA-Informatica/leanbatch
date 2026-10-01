@extends('layouts.app')

@section('title', 'Profiel')

@section('content')
    <div class="mx-auto max-w-5xl space-y-10 px-4 py-10 sm:px-6 lg:px-8 lg:py-16">

        <section class="text-center">
            <div class="mx-auto mb-4 flex h-24 w-24 items-center justify-center rounded-full bg-green-100 text-3xl font-bold text-green-800">
                B
            </div>
            <p class="mb-1 text-sm font-medium tracking-wide text-green-700">JOUW PROFIEL</p>
            <h1 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">Boris van der Meer</h1>
            <p class="mt-1 text-gray-500">Sportief · meal prep enthousiast</p>
        </section>

        <section class="grid grid-cols-3 gap-4">
            <div class="rounded-2xl border border-gray-100 bg-white p-4 text-center shadow-sm">
                <p class="text-2xl font-bold text-gray-900">24</p>
                <p class="mt-1 text-xs text-gray-500">maaltijden gepland</p>
            </div>

            <div class="rounded-2xl border border-gray-100 bg-white p-4 text-center shadow-sm">
                <p class="text-2xl font-bold text-gray-900">8</p>
                <p class="mt-1 text-xs text-gray-500">weken actief</p>
            </div>

            <div class="rounded-2xl border border-gray-100 bg-white p-4 text-center shadow-sm">
                <p class="text-2xl font-bold text-gray-900">42</p>
                <p class="mt-1 text-xs text-gray-500">producten bekeken</p>
            </div>
        </section>

        <section class="border-gray-100 overflow-hidden rounded-2xl border bg-white shadow-sm">

            <a href="#" class="flex items-center justify-between p-5 transition hover:bg-gray-50">
                <div class="flex items-center gap-4">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-50">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>

                    <div>
                        <p class="font-medium text-gray-900">Voorkeuren</p>
                        <p class="text-sm text-gray-500">Doelen, allergieën en porties</p>
                    </div>
                </div>

                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>

            <a href="#" class="flex items-center justify-between p-5 transition hover:bg-gray-50">
                <div class="flex items-center gap-4">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-50">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548-.707m2.828 9.9a5 5 0 11-7.072 0l.548-.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                    </div>

                    <div>
                        <p class="font-medium text-gray-900">Over ML-schattingen</p>
                        <p class="text-sm text-gray-500">Hoe PrepMate voorspellingen maakt</p>
                    </div>
                </div>

                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>

            <a href="#" class="flex items-center justify-between p-5 transition hover:bg-gray-50">
                <div class="flex items-center gap-4">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-50">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0v0z"/>
                        </svg>
                    </div>

                    <div>
                        <p class="font-medium text-gray-900">Brondata</p>
                        <p class="text-sm text-gray-500">Open Food Facts · mock service</p>
                    </div>
                </div>

                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>

        </section>

        {{-- Wachtwoord wijzigen --}}
        <section class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="mb-5 flex items-center gap-4">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-50">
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
                    <p class="font-medium text-gray-900">Wachtwoord wijzigen</p>
                    <p class="text-sm text-gray-500">Wijzig hier het wachtwoord van je account</p>
                </div>
            </div>

            <form action="{{ route('profile.password') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="password" class="mb-1 block text-sm font-medium text-gray-700">
                        Nieuw wachtwoord
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        minlength="6"
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-gray-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-100"
                        placeholder="Voer je nieuwe wachtwoord in"
                    >
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1 block text-sm font-medium text-gray-700">
                        Nieuw wachtwoord bevestigen
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        required
                        minlength="6"
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-gray-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-100"
                        placeholder="Voer je nieuwe wachtwoord opnieuw in"
                    >
                </div>

                @error('password')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror

                <button
                    type="submit"
                    class="rounded-xl bg-green-700 px-5 py-3 text-sm font-medium text-white transition hover:bg-green-800"
                >
                    Wachtwoord wijzigen
                </button>
            </form>
        </section>

    </div>

    {{-- Succesmelding --}}
    @if (session('success'))
        <div
            id="success-toast"
            class="fixed right-5 top-5 z-50 rounded-xl bg-green-700 px-6 py-4 text-sm font-medium text-white shadow-lg"
        >
            {{ session('success') }}
        </div>

        <script>
            setTimeout(() => {
                const toast = document.getElementById('success-toast');

                if (toast) {
                    toast.remove();
                }
            }, 3000);
        </script>
    @endif
@endsection
