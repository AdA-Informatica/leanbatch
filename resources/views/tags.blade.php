@extends('layouts.app')

@section('title', 'Tags beheren')

@section('content')
    <div class="mx-auto max-w-2xl space-y-8 px-4 py-10 sm:px-6 lg:px-8 lg:py-16">

        @if (session('status'))
            <p class="rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800" role="status">
                {{ session('status') }}
            </p>
        @endif

        @if ($errors->any())
            <p class="rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                {{ $errors->first() }}
            </p>
        @endif

        <div>
            <h1 class="text-xl font-semibold text-gray-900">Tags</h1>
            <p class="mt-1 text-sm text-gray-500">
                Gedeeld door alle gebruikers. Elk recept heeft minimaal één tag nodig.
            </p>
        </div>

        {{-- Nieuwe tag --}}
        <form method="POST" action="{{ route('tags.store') }}" class="flex gap-3">
            @csrf
            <input
                type="text"
                name="name"
                maxlength="30"
                required
                placeholder="Nieuwe tag, bijv. Thais"
                aria-label="Naam nieuwe tag"
                class="min-w-0 flex-1 rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-green-700"
            >
            <button type="submit"
                    class="cursor-pointer rounded-lg bg-green-700 px-5 py-3 text-sm font-semibold text-white hover:bg-green-800">
                Toevoegen
            </button>
        </form>

        {{-- Bestaande tags --}}
        @if ($rows->isEmpty())
            <p class="text-sm text-gray-500">Er zijn nog geen tags.</p>
        @else
            <ul class="divide-y divide-gray-100 rounded-2xl border border-gray-200 bg-white">
                @foreach ($rows as $row)
                    <li class="flex flex-wrap items-center gap-3 p-4">
                        <form method="POST" action="{{ route('tags.update', $row['tag']->getKey()) }}"
                              class="flex min-w-0 flex-1 items-center gap-2">
                            @csrf
                            @method('PUT')
                            <input
                                type="text"
                                name="name"
                                value="{{ $row['tag']->name }}"
                                maxlength="30"
                                required
                                aria-label="Naam van tag {{ $row['tag']->name }}"
                                class="min-w-0 flex-1 rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-green-700"
                            >
                            <button type="submit"
                                    class="cursor-pointer text-sm font-medium text-green-700 hover:text-green-800">
                                Opslaan
                            </button>
                        </form>

                        <span class="text-xs text-gray-500">
                            {{ $row['recipes'] }} {{ $row['recipes'] === 1 ? 'recept' : 'recepten' }}
                        </span>

                        <form method="POST" action="{{ route('tags.destroy', $row['tag']->getKey()) }}"
                              onsubmit="return confirm('Weet je zeker dat je deze tag wilt verwijderen?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    @disabled($row['recipes'] > 0)
                                    @if ($row['recipes'] > 0) title="Nog in gebruik door recepten" @endif
                                    class="cursor-pointer text-sm text-red-600 hover:text-red-800 disabled:cursor-not-allowed disabled:text-gray-300 disabled:hover:text-gray-300">
                                Verwijderen
                            </button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection
