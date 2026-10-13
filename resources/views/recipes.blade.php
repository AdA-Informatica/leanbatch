@extends('layouts.app')

@section('title', 'Mijn recepten')

@section('content')
    <div class="mx-auto max-w-7xl space-y-8 px-4 py-10 sm:px-6 lg:px-8 lg:py-16">

        @if (session('status'))
            <p class="rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800" role="status">
                {{ session('status') }}
            </p>
        @endif

        <div class="flex items-center justify-between gap-4">
            <h1 class="text-xl font-semibold text-gray-900">Mijn recepten</h1>
            <a href="{{ route('ingredients') }}"
               class="rounded-lg bg-green-700 px-5 py-3 text-sm font-semibold text-white hover:bg-green-800">
                Nieuw recept
            </a>
        </div>

        @if ($recipes->isEmpty())
            <p class="text-sm text-gray-500">
                Je hebt nog geen recepten. Kies ingrediënten en maak je eerste recept.
            </p>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($recipes as $recipe)
                    <x-recipes-card :recipe="$recipe" :actions="true"/>
                @endforeach
            </div>
        @endif
    </div>
@endsection
