
@extends('layouts.app')

@section('title', 'Productscanner')

@section('content')
<div class="mx-auto max-w-5xl space-y-8 px-4 py-8 sm:px-6 sm:py-12 lg:px-8">

    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-green-950 via-green-900 to-emerald-800 px-6 py-8 text-white shadow-xl sm:px-10 sm:py-10">
        <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full bg-green-400/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-1/3 h-56 w-56 rounded-full bg-emerald-300/10 blur-3xl"></div>

        <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
            <div class="max-w-xl">
                <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold tracking-wide text-green-100">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.5h4.5m-4.5 0V9m0-4.5L9 9.75m11.25-5.25h-4.5m4.5 0V9m0-4.5L15 9.75M3.75 19.5h4.5m-4.5 0V15m0 4.5L9 14.25m11.25 5.25h-4.5m4.5 0V15m0 4.5L15 14.25" />
                    </svg>
                    LEANBATCH PRODUCTSCANNER
                </div>

                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                    Slimmer kiezen,<br>
                    <span class="text-green-300">begint hier.</span>
                </h1>

                <p class="mt-4 max-w-lg text-sm leading-6 text-green-100/80 sm:text-base">
                    Scan een barcode en ontdek direct de voedingswaarden.
                    Vergelijk calorieën en ontdek een mogelijk slanker alternatief.
                </p>
            </div>

            <div class="hidden shrink-0 items-center justify-center sm:flex">
                <div class="flex h-28 w-28 items-center justify-center rounded-3xl border border-white/15 bg-white/10 shadow-inner backdrop-blur-sm">
                    <svg class="h-16 w-16 text-green-200" fill="none" viewBox="0 0 64 64" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 22V12a3 3 0 013-3h10M42 9h10a3 3 0 013 3v10M55 42v10a3 3 0 01-3 3H42M22 55H12a3 3 0 01-3-3V42" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 27v10m6-10v10m5-10v10m7-10v10m5-10v10m6-10v10" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="relative mt-8 grid grid-cols-3 gap-3 border-t border-white/15 pt-6">
            <div>
                <p class="text-xs text-green-200/70">Stap 1</p>
                <p class="mt-1 text-sm font-semibold text-white">Scan</p>
            </div>
            <div>
                <p class="text-xs text-green-200/70">Stap 2</p>
                <p class="mt-1 text-sm font-semibold text-white">Vergelijk</p>
            </div>
            <div>
                <p class="text-xs text-green-200/70">Stap 3</p>
                <p class="mt-1 text-sm font-semibold text-white">Kies bewust</p>
            </div>
        </div>
    </section>

    <section class="grid items-start gap-6 lg:grid-cols-[minmax(0,1.5fr)_minmax(260px,0.8fr)]">

        <div class="overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-sm">
            <div class="flex items-center justify-between gap-4 border-b border-gray-100 px-5 py-5 sm:px-7">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Barcode scannen</h2>
                    <p class="mt-1 text-sm text-gray-500">Richt je camera op de barcode.</p>
                </div>

                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-green-50 text-green-700">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="6" width="18" height="12" rx="2" />
                        <path stroke-linecap="round" d="M7 9v6m3-6v6m3-6v6m3-6v6m2-6v6" />
                    </svg>
                </div>
            </div>

            <div class="p-4 sm:p-6">
                <div class="relative overflow-hidden rounded-2xl bg-gray-950 p-2">
                    <div id="reader" class="min-h-[280px] w-full overflow-hidden rounded-xl bg-gray-950"></div>
                </div>

                <div class="mt-5 flex items-start gap-3 rounded-2xl bg-gray-50 p-4">
                    <div class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-green-100 text-green-700">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M9.09 9a3 3 0 015.82 1c0 2-3 3-3 3m-8.16-1a8.25 8.25 0 1116.5 0 8.25 8.25 0 01-16.5 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800">Scantip</p>
                        <p class="mt-1 text-sm leading-5 text-gray-500">
                            Zorg voor voldoende licht en houd de barcode rustig in beeld.
                        </p>
                    </div>
                </div>

                <div class="mt-5 flex flex-col gap-3 sm:flex-row">
                    <button id="startBtn" type="button"
                            class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-green-700 px-5 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-green-800 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-40">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 7.5A2.25 2.25 0 016 5.25h1.5l1.5-1.5h6l1.5 1.5H18a2.25 2.25 0 012.25 2.25v10.125A2.625 2.625 0 0117.625 20.25H6.375a2.625 2.625 0 01-2.625-2.625V7.5z" />
                            <circle cx="12" cy="12.75" r="3.25" />
                        </svg>
                        Start scannen
                    </button>

                    <button id="stopBtn" type="button" disabled
                            class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-5 py-3.5 text-sm font-bold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-40">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <rect x="6" y="6" width="12" height="12" rx="2" />
                        </svg>
                        Stop scannen
                    </button>
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <div class="rounded-3xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 19.5V14m5 5.5V9m5 10.5V4.5m5 15v-8" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="font-bold text-gray-900">Jouw productanalyse</h2>
                        <p class="text-xs text-gray-500">Voedingswaarden in één overzicht</p>
                    </div>
                </div>

                <div class="mt-5 space-y-3">
                    <div class="flex items-center gap-3 rounded-2xl bg-green-50 p-4">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-green-700 shadow-sm">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75c-2.5 3-6 6.75-6 10.5a6 6 0 0012 0c0-3.75-3.5-7.5-6-10.5z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900">Eiwitten</p>
                            <p class="text-xs text-gray-500">Per 100 gram en per portie</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 rounded-2xl bg-orange-50 p-4">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-orange-700 shadow-sm">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2m6.36.64l-1.42 1.42M21 12h-2M5 12H3m2.64-6.36l1.42 1.42M8 16.5a5 5 0 117.99-.5H8a5 5 0 010 .5zM9 19h6m-5 2h4" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900">Calorieën</p>
                            <p class="text-xs text-gray-500">Vergelijkbaar per 100 g/ml</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 rounded-2xl bg-blue-50 p-4">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-blue-700 shadow-sm">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75l2.25 2.25L15 9.75M12 3l2.25 1.5 2.75-.25 1.25 2.5 2.5 1.25-.25 2.75L22 13l-1.5 2.25.25 2.75-2.5 1.25L17 21.75l-2.75-.25L12 23l-2.25-1.5L7 21.75l-1.25-2.5-2.5-1.25.25-2.75L2 13l1.5-2.25-.25-2.75 2.5-1.25L7 4.25l2.75.25L12 3z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900">Slim alternatief</p>
                            <p class="text-xs text-gray-500">Zoek een vergelijkbaar product</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-3xl border border-green-100 bg-gradient-to-br from-green-50 to-white p-5 sm:p-6">
                <div class="flex items-start gap-3">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-green-100 text-green-700">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8.25v.008M12 11.25v4.5m8.25-3.75a8.25 8.25 0 11-16.5 0 8.25 8.25 0 0116.5 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-gray-900">Duidelijk en transparant</h3>
                        <p class="mt-1 text-sm leading-6 text-gray-600">
                            Productgegevens komen van Open Food Facts. Sommige voedingswaarden kunnen ontbreken of geschat zijn.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="flex flex-col items-center gap-2 rounded-2xl border border-gray-200 bg-white px-5 py-5 text-center shadow-sm">
        <div class="flex items-center gap-2">
            <span class="relative flex h-2.5 w-2.5">
                <span class="absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-40"></span>
                <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-green-600"></span>
            </span>
            <span id="status" class="text-sm font-semibold text-gray-800">Klaar om te scannen</span>
        </div>
        <p id="substatus" class="text-sm text-gray-500">Klik op ‘Start scannen’ om de camera te activeren.</p>
        <p id="productMessage" role="status" aria-live="polite" class="text-center text-sm text-gray-500"></p>
    </div>

    <section id="result" class="hidden scroll-mt-8">
        <div class="overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-sm">
            <div class="bg-gradient-to-r from-green-950 to-green-800 px-6 py-6 text-white sm:px-8">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/10">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 3.75h14A1.25 1.25 0 0120.25 5v14A1.25 1.25 0 0119 20.25H5A1.25 1.25 0 013.75 19V5A1.25 1.25 0 015 3.75z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8h9m-9 4h9m-9 4h5" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold tracking-widest text-green-200">SCANRESULTAAT</p>
                        <h2 class="mt-1 text-xl font-bold sm:text-2xl">Productanalyse</h2>
                    </div>
                </div>
            </div>

            <div class="p-5 sm:p-8">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                    <div class="flex h-24 w-24 shrink-0 items-center justify-center rounded-2xl bg-gray-50 p-2 ring-1 ring-gray-100">
                        <img id="productImage" src="" alt="Productafbeelding" class="hidden max-h-full max-w-full rounded-xl object-contain">
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold uppercase tracking-wider text-green-700">Product gescand</p>
                        <h3 id="productName" class="mt-1 text-2xl font-extrabold tracking-tight text-gray-900">Productnaam</h3>
                        <p id="productBrand" class="mt-1 text-sm text-gray-500"></p>
                    </div>
                </div>

                <div class="mt-6 rounded-2xl bg-gray-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Barcode</p>
                    <p id="productBarcode" class="mt-1 break-all font-mono text-sm font-semibold text-gray-800"></p>
                </div>

                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl border border-green-100 bg-gradient-to-br from-green-50 to-white p-5">
                        <div class="flex items-center gap-2 text-green-800">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75c-2.5 3-6 6.75-6 10.5a6 6 0 0012 0c0-3.75-3.5-7.5-6-10.5z" />
                            </svg>
                            <p class="text-sm font-semibold">Eiwit per 100 gram</p>
                        </div>
                        <p class="mt-4 text-4xl font-extrabold tracking-tight text-green-800"><span id="protein100g">—</span></p>
                    </div>

                    <div class="rounded-2xl border border-gray-200 bg-gray-50 p-5">
                        <div class="flex items-center gap-2 text-gray-700">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75c-2.5 3-6 6.75-6 10.5a6 6 0 0012 0c0-3.75-3.5-7.5-6-10.5z" />
                            </svg>
                            <p class="text-sm font-semibold">Eiwit per portie</p>
                        </div>
                        <p class="mt-4 text-4xl font-extrabold tracking-tight text-gray-900"><span id="proteinServing">—</span></p>
                        <p id="servingSize" class="mt-2 text-xs text-gray-500"></p>
                    </div>

                    <div class="rounded-2xl border border-orange-100 bg-gradient-to-br from-orange-50 to-white p-5 sm:col-span-2">
                        <div class="flex items-center gap-2 text-orange-800">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2m6.36.64l-1.42 1.42M21 12h-2M5 12H3m2.64-6.36l1.42 1.42M8 16.5a5 5 0 117.99-.5H8a5 5 0 010 .5zM9 19h6m-5 2h4" />
                            </svg>
                            <p class="text-sm font-semibold">Calorieën per 100 g/ml</p>
                        </div>
                        <p class="mt-4 text-4xl font-extrabold tracking-tight text-orange-800"><span id="calories100g">—</span></p>
                    </div>
                </div>

                <div id="alternative" class="mt-6 hidden overflow-hidden rounded-2xl border border-blue-100 bg-blue-50">
                    <div class="border-b border-blue-100 px-5 py-4">
                        <p class="text-xs font-bold tracking-widest text-blue-700">AANBEVOLEN ALTERNATIEF</p>
                        <h3 class="mt-1 text-lg font-bold text-gray-900">Een vergelijkbaar product met minder calorieën</h3>
                    </div>

                    <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center">
                        <div class="flex h-24 w-24 shrink-0 items-center justify-center rounded-2xl bg-white p-2 ring-1 ring-blue-100">
                            <img id="alternativeImage" src="" alt="Alternatief product" class="hidden max-h-full max-w-full rounded-xl object-contain">
                        </div>
                        <div class="min-w-0 flex-1">
                            <p id="alternativeName" class="text-lg font-bold text-gray-900"></p>
                            <p id="alternativeBrand" class="mt-1 text-sm text-gray-500"></p>
                            <p class="mt-3 text-sm text-gray-600">Calorieën per 100 g/ml</p>
                            <p class="mt-1 text-2xl font-extrabold text-blue-900"><span id="alternativeCalories"></span></p>
                            <p id="alternativeDifference" class="mt-2 text-sm font-semibold text-green-700"></p>
                        </div>
                    </div>
                </div>

                <p id="noAlternative" class="mt-6 hidden rounded-2xl border border-gray-200 bg-gray-50 p-5 text-sm leading-6 text-gray-600">
                    Geen vergelijkbaar product met minder calorieën gevonden.
                </p>

                <p class="mt-6 text-xs leading-5 text-gray-400">
                    Voedingsinformatie is afkomstig van Open Food Facts en kan onvolledig zijn. Calorieën worden vergeleken per 100 g/ml tussen producten met overeenkomende categorieën.
                </p>
            </div>
        </div>
    </section>

</div>
@endsection

<script src="https://unpkg.com/html5-qrcode"></script>
@vite('resources/js/scanner.js')
