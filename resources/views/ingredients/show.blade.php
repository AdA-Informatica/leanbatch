@extends('layouts.app')

@section('title', $product ? $product->get('product_name', 'Productdetails') : 'Product niet gevonden')

@section('content')
    <main class="mx-auto max-w-5xl px-4 py-8 sm:py-12">
        <a href="{{ url()->previous() }}"
           class="group inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-medium text-gray-600 shadow-sm ring-1 ring-gray-200 transition hover:text-gray-900 hover:ring-gray-300">
            <svg class="h-4 w-4 transition group-hover:-translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Terug
        </a>

        @if ($product)
            {{-- Hero --}}
            <div class="mt-8 grid items-start gap-8 md:grid-cols-5 lg:gap-12">
                {{-- Afbeelding --}}
                <div class="md:col-span-2 md:sticky md:top-8">
                    <div class="flex aspect-square items-center justify-center overflow-hidden rounded-3xl bg-gradient-to-br from-green-50 via-white to-emerald-50 p-8 shadow-sm ring-1 ring-gray-200">
                        @if ($product->get('image_front_url'))
                            <img
                                src="{{ $product->get('image_front_url') }}"
                                alt="{{ $product->get('product_name', 'Product') }}"
                                class="max-h-full max-w-full object-contain drop-shadow-lg"
                            >
                        @else
                            <div class="text-center text-gray-400">
                                <svg class="mx-auto h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.16-5.16a2.25 2.25 0 013.18 0l5.16 5.16m-1.5-1.5l1.41-1.41a2.25 2.25 0 013.18 0l2.25 2.25M3.75 19.5h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z" />
                                </svg>
                                <p class="mt-2 text-sm">Geen afbeelding beschikbaar</p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Info --}}
                <section class="md:col-span-3">
                    <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-green-800">
                        Productdetails
                    </span>

                    <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                        {{ $product->get('product_name', 'Onbekend product') }}
                    </h1>

                    <div class="mt-4 flex flex-wrap items-center gap-2">
                        @if ($product->get('brands'))
                            <span class="rounded-full bg-gray-100 px-3 py-1 text-sm font-medium text-gray-700">
                                {{ $product->get('brands') }}
                            </span>
                        @endif

                        @if ($product->get('quantity'))
                            <span class="rounded-full bg-gray-100 px-3 py-1 text-sm text-gray-600">
                                {{ $product->get('quantity') }}
                            </span>
                        @endif

                        <span class="rounded-full bg-gray-100 px-3 py-1 font-mono text-xs text-gray-500">
                            {{ $product->get('code') }}
                        </span>
                    </div>

                    {{-- Voedingswaarden --}}
                    <div class="mt-10">
                        <div class="flex items-baseline justify-between gap-4">
                            <h2 class="text-xl font-bold text-gray-900">Voedingswaarden</h2>
                            <span class="text-xs text-gray-500">per 100 g / 100 ml</span>
                        </div>

                        <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3">
                            @foreach ($nutrition as $item)
                                @php $first = $loop->first; @endphp

                                <div class="relative overflow-hidden rounded-2xl p-4 ring-1 transition hover:-translate-y-0.5 hover:shadow-md
                                    {{ $first
                                        ? 'col-span-2 bg-gradient-to-br from-green-600 to-emerald-700 text-white ring-green-700 sm:col-span-3'
                                        : 'bg-white text-gray-900 ring-gray-200' }}">

                                    <p class="text-xs font-medium uppercase tracking-wide {{ $first ? 'text-green-100' : 'text-gray-500' }}">
                                        {{ $item['label'] }}
                                    </p>

                                    @if ($item['value'] !== null)
                                        <p class="mt-2 flex items-baseline gap-1">
                                            <span class="{{ $first ? 'text-4xl' : 'text-2xl' }} font-bold tabular-nums">
                                                {{ round($item['value'], 1) }}
                                            </span>
                                            <span class="text-sm font-medium {{ $first ? 'text-green-100' : 'text-gray-500' }}">
                                                {{ $item['unit'] }}
                                            </span>
                                        </p>

                                        @if ($item['estimated'])
                                            <span class="mt-2 inline-block rounded-full px-2 py-0.5 text-[11px] font-medium
                                                {{ $first ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-700' }}">
                                                geschat
                                            </span>
                                        @endif
                                    @else
                                        <p class="mt-2 text-lg font-medium {{ $first ? 'text-green-100' : 'text-gray-400' }}">
                                            Onbekend
                                        </p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>
            </div>

            {{-- Ingrediënten --}}
            @if ($product->get('ingredients_text'))
                <section class="mt-12 rounded-3xl bg-gray-50 p-6 ring-1 ring-gray-200 sm:p-8">
                    <h2 class="text-xl font-bold text-gray-900">Ingrediënten</h2>

                    <p class="mt-3 max-w-3xl leading-7 text-gray-600">
                        {{ $product->get('ingredients_text') }}
                    </p>
                </section>
            @endif

            <p class="mt-8 text-center text-xs text-gray-400">
                Productgegevens afkomstig van Open Food Facts.
            </p>
        @else
            <div class="mt-10 rounded-3xl bg-gradient-to-br from-gray-50 to-white p-10 text-center shadow-sm ring-1 ring-gray-200 sm:p-16">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z" />
                    </svg>
                </div>

                <h1 class="mt-5 text-2xl font-bold text-gray-900">
                    Product niet gevonden
                </h1>
                <p class="mt-2 text-sm text-gray-500">
                    Het opgevraagde product kon helaas niet worden gevonden.
                </p>
                <div class="mt-6">
                    <a href="{{ url()->previous() }}"
                       class="inline-flex items-center rounded-full bg-green-700 px-5 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-green-800">
                        &larr; Terug naar vorige pagina
                    </a>
                </div>
            </div>
        @endif
    </main>
@endsection
