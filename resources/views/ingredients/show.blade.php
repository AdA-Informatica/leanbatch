
@extends('layouts.app')

@section('title', $product->get('product_name', 'Productdetails'))

@section('content')
    <main class="mx-auto max-w-4xl px-4 py-8">
        <a href="{{ url()->previous() }}"
           class="text-sm text-gray-500 hover:text-gray-900">
            &larr; Terug
        </a>

        <div class="mt-6 grid gap-8 md:grid-cols-2">
            <div class="flex items-center justify-center rounded-2xl bg-gray-50 p-6">
                @if ($product->get('image_front_url'))
                    <img
                        src="{{ $product->get('image_front_url') }}"
                        alt="{{ $product->get('product_name', 'Product') }}"
                        class="max-h-80 max-w-full object-contain"
                    >
                @else
                    <p class="text-gray-400">Geen afbeelding beschikbaar</p>
                @endif
            </div>

            <section>
                <p class="text-sm font-medium text-green-700">
                    Productdetails
                </p>

                <h1 class="mt-2 text-3xl font-bold text-gray-900">
                    {{ $product->get('product_name', 'Onbekend product') }}
                </h1>

                @if ($product->get('brands'))
                    <p class="mt-2 text-gray-500">
                        {{ $product->get('brands') }}
                    </p>
                @endif

                @if ($product->get('quantity'))
                    <p class="mt-1 text-sm text-gray-500">
                        {{ $product->get('quantity') }}
                    </p>
                @endif

                <p class="mt-3 text-xs text-gray-400">
                    Barcode: {{ $product->get('code') }}
                </p>

                <h2 class="mt-8 text-xl font-semibold">
                    Voedingswaarden
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Per 100 gram of 100 ml, afhankelijk van het product.
                </p>

                <div class="mt-4 divide-y divide-gray-200 rounded-xl border border-gray-200">
                    @foreach ($nutrition as $item)
                        <div class="flex items-center justify-between gap-4 px-4 py-3">
                            <span class="text-gray-700">
                                {{ $item['label'] }}
                            </span>

                            <span class="font-semibold text-gray-900">
                                @if ($item['value'] !== null)
                                    {{ round($item['value'], 1) }} {{ $item['unit'] }}
                                    @if ($item['estimated'])
                                        <span class="text-xs font-normal text-amber-600">(geschat)</span>
                                    @endif
                                @else
                                    Onbekend
                                @endif
                            </span>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        @if ($product->get('ingredients_text'))
            <section class="mt-10">
                <h2 class="text-xl font-semibold">Ingrediënten</h2>

                <p class="mt-3 leading-7 text-gray-600">
                    {{ $product->get('ingredients_text') }}
                </p>
            </section>
        @endif

        <p class="mt-8 text-xs text-gray-400">
            Productgegevens afkomstig van Open Food Facts.
        </p>
    </main>
@endsection
