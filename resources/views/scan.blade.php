@extends('layouts.app')

@section('title', 'Scannen')

@section('content')
<div class="mx-auto max-w-3xl space-y-8 px-4 py-10 sm:px-6 lg:px-8 lg:py-14">

    {{-- Header --}}
    <section class="text-center">
        <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">
            Scan je product<br>
            <span class="text-green-700">direct</span>
        </h1>

        <p class="mx-auto mt-3 max-w-md text-base text-gray-500">
            Scan een barcode en bekijk direct het eiwitgehalte en de calorieën.
            We zoeken ook een vergelijkbaar product met minder calorieën.
        </p>
    </section>

    {{-- Status --}}
    <div class="text-center">
        <div id="status"
             class="inline-flex items-center gap-2 rounded-full border border-green-100 bg-white px-4 py-2 text-sm font-semibold text-gray-800 shadow-sm">
            Klaar om te scannen
        </div>

        <p id="substatus" class="mt-2 text-sm text-gray-500">
            Klik op de knop om de camera te starten.
        </p>
    </div>

    {{-- Camera --}}
    <div class="rounded-3xl border border-green-100 bg-white p-3 shadow-sm">
        <div id="reader"
             class="min-h-[280px] w-full overflow-hidden rounded-2xl bg-gray-900">
        </div>
    </div>

    {{-- Knoppen --}}
    <div class="flex flex-col gap-3 sm:flex-row">
        <button id="startBtn"
                type="button"
                class="flex-1 rounded-2xl bg-green-700 py-4 text-base font-bold text-white transition hover:bg-green-800 disabled:opacity-40">
            Start scannen
        </button>

        <button id="stopBtn"
                type="button"
                disabled
                class="flex-1 rounded-2xl border-2 border-gray-200 bg-white py-4 text-base font-bold text-gray-600 transition hover:bg-gray-50 disabled:opacity-40">
            Stop
        </button>
    </div>

    {{-- Melding --}}
    <p id="productMessage"
       role="status"
       aria-live="polite"
       class="text-center text-sm text-gray-500">
    </p>

    {{-- Resultaat --}}
    <div id="result" class="hidden">
        <div class="rounded-3xl border border-green-100 bg-white p-6 shadow-sm sm:p-8">

            {{-- Productinformatie --}}
            <div class="mb-6 flex items-center gap-4">
                <img id="productImage"
                     src=""
                     alt="Productafbeelding"
                     class="hidden h-20 w-20 rounded-xl object-contain">

                <div>
                    <p class="text-xs font-bold tracking-wider text-green-700">
                        PRODUCT GESCAND
                    </p>

                    <h2 id="productName"
                        class="text-xl font-bold text-gray-900">
                        Productnaam
                    </h2>

                    <p id="productBrand" class="mt-1 text-sm text-gray-500"></p>
                </div>
            </div>

            {{-- Barcode --}}
            <div class="rounded-xl bg-gray-50 p-4">
                <p class="text-sm text-gray-500">Barcode</p>
                <p id="productBarcode"
                   class="mt-1 break-all font-semibold text-gray-900"></p>
            </div>

            {{-- Voedingswaarden --}}
            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">

                {{-- Eiwit per 100 gram --}}
                <div class="rounded-2xl border border-green-100 bg-green-50 p-5">
                    <p class="text-sm font-medium text-gray-600">
                        Eiwit per 100 gram
                    </p>
                    <p class="mt-2 text-3xl font-extrabold text-green-800">
                        <span id="protein100g">—</span>
                    </p>
                </div>

                {{-- Eiwit per portie --}}
                <div class="rounded-2xl border border-gray-200 bg-gray-50 p-5">
                    <p class="text-sm font-medium text-gray-600">
                        Eiwit per portie
                    </p>
                    <p class="mt-2 text-3xl font-extrabold text-gray-900">
                        <span id="proteinServing">—</span>
                    </p>
                    <p id="servingSize" class="mt-2 text-xs text-gray-500"></p>
                </div>

                {{-- Calorieën per 100 gram/ml --}}
                <div class="rounded-2xl border border-orange-100 bg-orange-50 p-5 sm:col-span-2">
                    <p class="text-sm font-medium text-gray-600">
                        Calorieën per 100 g/ml
                    </p>
                    <p class="mt-2 text-3xl font-extrabold text-orange-800">
                        <span id="calories100g">—</span>
                    </p>
                </div>

            </div>

            {{-- Alternatief met minder calorieën --}}
            <div id="alternative"
                 class="mt-6 hidden rounded-2xl border border-blue-100 bg-blue-50 p-5">

                <p class="text-xs font-bold tracking-wider text-blue-700">
                    AANBEVOLEN ALTERNATIEF
                </p>

                <h3 class="mt-2 text-lg font-bold text-gray-900">
                    Vergelijkbaar product met minder calorieën
                </h3>

                <div class="mt-4 flex items-center gap-4">
                    <img id="alternativeImage"
                         src=""
                         alt="Alternatief product"
                         class="hidden h-20 w-20 rounded-xl object-contain">

                    <div class="min-w-0">
                        <p id="alternativeName"
                           class="font-semibold text-gray-900"></p>

                        <p id="alternativeBrand"
                           class="mt-1 text-sm text-gray-500"></p>

                        <p class="mt-2 text-sm text-gray-600">
                            Calorieën per 100 g/ml:
                            <strong id="alternativeCalories"
                                    class="text-gray-900"></strong>
                        </p>

                        <p id="alternativeDifference"
                           class="mt-1 text-sm font-semibold text-green-700"></p>
                    </div>
                </div>
            </div>

            {{-- Geen alternatief gevonden --}}
            <p id="noAlternative"
               class="mt-6 hidden rounded-xl bg-gray-50 p-4 text-sm text-gray-500">
                Geen vergelijkbaar product met minder calorieën gevonden.
            </p>

            {{-- Bronvermelding --}}
            <p class="mt-6 text-xs text-gray-400">
                Voedingsinformatie is afkomstig van Open Food Facts en kan
                onvolledig zijn. Calorieën worden vergeleken per 100 g/ml
                tussen producten met overeenkomende categorieën.
            </p>

        </div>
    </div>

</div>
@endsection

{{-- Scannerbibliotheek en eigen JavaScript --}}
<script src="https://unpkg.com/html5-qrcode"></script>
@vite('resources/js/scanner.js')

