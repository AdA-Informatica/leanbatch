@extends('layouts.app')

@section('title', 'Wachtwoord wijzigen')

@section('content')
<div class="mx-auto max-w-lg space-y-8 px-4 py-10 sm:px-6 lg:px-8 lg:py-14">

    {{-- Terug naar profiel --}}
    <div>
        <a href="{{ route('profile') }}" class="text-sm font-medium text-gray-500 transition hover:text-gray-800">
            ← Terug naar profiel
        </a>
    </div>

    {{-- Header --}}
    <div class="text-center">
        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-green-50">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
        </div>
        <h1 class="text-2xl font-semibold tracking-tight text-gray-900">Wachtwoord wijzigen</h1>
        <p class="mt-1 text-sm text-gray-500">Kies een nieuw wachtwoord voor je account</p>
    </div>

    {{-- Formulier --}}
    <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
        <form action="{{ route('profile.password') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700">
                    Nieuw wachtwoord
                </label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    minlength="6"
                    class="w-full rounded-xl border border-gray-200 px-4 py-3 text-gray-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-100"
                    placeholder="Minimaal 6 tekens"
                >
            </div>

            <div>
                <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-gray-700">
                    Nieuw wachtwoord bevestigen
                </label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    required
                    minlength="6"
                    class="w-full rounded-xl border border-gray-200 px-4 py-3 text-gray-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-100"
                    placeholder="Herhaal je nieuwe wachtwoord"
                >
            </div>

            @error('password')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror

            <button
                type="submit"
                class="cursor-pointer w-full rounded-xl bg-green-700 px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-green-800"
            >
                Wachtwoord opslaan
            </button>
        </form>
    </section>

</div>
@endsection
