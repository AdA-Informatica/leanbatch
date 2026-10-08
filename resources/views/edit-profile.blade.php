@extends('layouts.app')

@section('title', 'Gegevens bewerken')

@section('content')
<div class="mx-auto max-w-lg space-y-8 px-4 py-10 sm:px-6 lg:px-8 lg:py-14">

    <div>
        <a href="{{ route('profile') }}" class="text-sm font-medium text-gray-500 transition hover:text-gray-800">
            ← Terug naar profiel
        </a>
    </div>

    <div class="text-center">
        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-green-50">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
            </svg>
        </div>
        <h1 class="text-2xl font-semibold tracking-tight text-gray-900">Gegevens bewerken</h1>
        <p class="mt-1 text-sm text-gray-500">Pas je accountgegevens aan</p>
    </div>

    <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
        <form action="{{ route('profile.update') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="first_name" class="mb-1.5 block text-sm font-medium text-gray-700">Voornaam</label>
                <input type="text" id="first_name" name="first_name" required
                       value="{{ old('first_name', $user->first_name) }}"
                       class="w-full rounded-xl border border-gray-200 px-4 py-3 text-gray-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-100">
                @error('first_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="insertion" class="mb-1.5 block text-sm font-medium text-gray-700">Tussenvoegsel</label>
                <input type="text" id="insertion" name="insertion"
                       value="{{ old('insertion', $user->insertion) }}"
                       class="w-full rounded-xl border border-gray-200 px-4 py-3 text-gray-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-100">
                @error('insertion')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="last_name" class="mb-1.5 block text-sm font-medium text-gray-700">Achternaam</label>
                <input type="text" id="last_name" name="last_name" required
                       value="{{ old('last_name', $user->last_name) }}"
                       class="w-full rounded-xl border border-gray-200 px-4 py-3 text-gray-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-100">
                @error('last_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="date_of_birth" class="mb-1.5 block text-sm font-medium text-gray-700">Geboortedatum</label>
                <input type="date" id="date_of_birth" name="date_of_birth" required
                       value="{{ old('date_of_birth', optional($user->date_of_birth)->format('Y-m-d') ?? $user->date_of_birth) }}"
                       class="w-full rounded-xl border border-gray-200 px-4 py-3 text-gray-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-100">
                @error('date_of_birth')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700">E-mailadres</label>
                <input type="email" id="email" name="email" required
                       value="{{ old('email', $user->email) }}"
                       class="w-full rounded-xl border border-gray-200 px-4 py-3 text-gray-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-100">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="username" class="mb-1.5 block text-sm font-medium text-gray-700">Gebruikersnaam</label>
                <input type="text" id="username" name="username" required
                       value="{{ old('username', $user->username) }}"
                       class="w-full rounded-xl border border-gray-200 px-4 py-3 text-gray-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-100">
                @error('username')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="w-full rounded-xl bg-green-700 px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-green-800">
                Gegevens opslaan
            </button>
        </form>
    </section>

</div>
@endsection
