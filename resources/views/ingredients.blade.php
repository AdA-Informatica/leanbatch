@extends('layouts.app')

@section('title', 'Ingrediënten')

@section('content')
    <div class="mx-auto max-w-7xl space-y-8 px-4 py-10 sm:px-6 lg:px-8 lg:py-16">

        {{-- zoeken --}}
        <section>
            <form method="GET" action="{{ route('ingredients') }}" class="max-w-md" role="search">
                <label for="q" class="sr-only">Zoek ingrediënt</label>
                <div class="relative">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400"
                         xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd"
                              d="M9 3.5a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11ZM2 9a7 7 0 1 1 12.452 4.391l3.328 3.329a.75.75 0 1 1-1.06 1.06l-3.329-3.328A7 7 0 0 1 2 9Z"
                              clip-rule="evenodd"/>
                    </svg>
                    <input type="search" id="q" name="q"
                           placeholder="Zoek ingrediënt, bijv. kipfilet"
                           class="w-full rounded-lg border border-gray-300 bg-white py-3 pl-10 pr-4 text-sm text-gray-900 placeholder:text-gray-400 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-700">
                </div>
            </form>
        </section>
    </div>
@endsection
