@extends('layouts.app')

@section('title', 'Productscanner')

@section('content')
<div class="mx-auto max-w-2xl space-y-6 px-4 py-10 sm:px-6 lg:px-8">

    <section class="relative overflow-hidden rounded-3xl border border-green-100 bg-gradient-to-br from-green-50 via-white to-emerald-50 px-6 py-6 sm:px-8">
        <div class="pointer-events-none absolute -right-10 -top-10 h-36 w-36 rounded-full bg-green-200/40 blur-2xl"></div>
        <div class="pointer-events-none absolute -bottom-12 left-10 h-28 w-28 rounded-full bg-emerald-200/30 blur-2xl"></div>

        <div class="relative flex items-start gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-green-700 text-white shadow-sm">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.5h4.5m-4.5 0V9m0-4.5L9 9.75m11.25-5.25h-4.5m4.5 0V9m0-4.5L15 9.75M3.75 19.5h4.5m-4.5 0V15m0 4.5L9 14.25m11.25 5.25h-4.5m4.5 0V15m0 4.5L15 14.25" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold tracking-wide text-green-700">LEANBATCH · SCANNER</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">
                    Scan je product
                </h1>
                <p class="mt-2 max-w-md text-sm leading-6 text-gray-600">
                    Eiwit, calorieën en een slimmer alternatief — met één barcode.
                </p>
            </div>
        </div>

        <div class="relative mt-5 flex flex-wrap gap-2">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/80 px-3 py-1 text-xs font-medium text-gray-600 ring-1 ring-green-100">
                <span class="h-1.5 w-1.5 rounded-full bg-green-600"></span>
                Stil houden
            </span>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/80 px-3 py-1 text-xs font-medium text-gray-600 ring-1 ring-green-100">
                <span class="h-1.5 w-1.5 rounded-full bg-green-600"></span>
                Goed licht
            </span>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/80 px-3 py-1 text-xs font-medium text-gray-600 ring-1 ring-green-100">
                <span class="h-1.5 w-1.5 rounded-full bg-green-600"></span>
                Dichtbij houden
            </span>
        </div>
    </section>

    <section class="overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-gray-100 px-5 py-3.5">
            <div>
                <h2 class="text-sm font-semibold text-gray-900">Camera</h2>
                <p class="text-xs text-gray-500">Richt op de barcode</p>
            </div>
            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-green-50 text-green-700">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z" />
                </svg>
            </div>
        </div>

        <div class="p-4 sm:p-5">
            <div class="overflow-hidden rounded-2xl bg-gray-950 p-1.5 ring-1 ring-gray-900/10">
                <div id="reader" class="min-h-[300px] w-full overflow-hidden rounded-xl bg-gray-900 sm:min-h-[320px]"></div>
            </div>

            <div class="mt-4 flex flex-col gap-3 sm:flex-row">
                <button id="startBtn" type="button"
                        class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-green-700 px-5 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-green-800 disabled:cursor-not-allowed disabled:opacity-40">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.347a1.125 1.125 0 010 1.972l-11.54 6.347a1.125 1.125 0 01-1.667-.986V5.653z" />
                    </svg>
                    Start scannen
                </button>
                <button id="stopBtn" type="button" disabled
                        class="flex flex-1 items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-5 py-3.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-40">
                    Stop
                </button>
            </div>
        </div>
    </section>

    <div class="rounded-2xl border border-gray-100 bg-white px-5 py-4 text-center shadow-sm">
        <div class="inline-flex items-center gap-2">
            <span class="relative flex h-2.5 w-2.5">
                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-green-400 opacity-40"></span>
                <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-green-600"></span>
            </span>
            <p id="status" class="text-sm font-semibold text-gray-800">Klaar om te scannen</p>
        </div>
        <p id="substatus" class="mt-1 text-sm text-gray-500">Klik op Start om de camera te openen.</p>
        <p id="productMessage" role="status" aria-live="polite" class="mt-1 text-sm text-gray-500"></p>
    </div>

    <section id="result" class="hidden">
        <div class="overflow-hidden rounded-3xl border border-green-100 bg-white shadow-sm">
            <div class="border-b border-green-50 bg-gradient-to-r from-green-50 to-emerald-50/50 px-5 py-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-green-700">Resultaat</p>
                <div class="mt-3 flex items-center gap-4">
                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-white shadow-sm ring-1 ring-gray-100">
                        <img id="productImage" src="" alt="" class="hidden max-h-full max-w-full rounded-lg object-contain">
                    </div>
                    <div class="min-w-0">
                        <h2 id="productName" class="text-lg font-bold text-gray-900">Productnaam</h2>
                        <p id="productBrand" class="mt-0.5 text-sm text-gray-500"></p>
                    </div>
                </div>
            </div>

            <div class="space-y-4 p-5">
                <div class="rounded-xl bg-gray-50 px-4 py-3">
                    <p class="text-xs text-gray-500">Barcode</p>
                    <p id="productBarcode" class="mt-0.5 break-all font-mono text-sm font-medium text-gray-800"></p>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div class="rounded-2xl border border-green-100 bg-green-50 p-4">
                        <p class="text-xs font-medium text-gray-600">Eiwit per 100 g</p>
                        <p class="mt-1 text-2xl font-bold text-green-800"><span id="protein100g">—</span></p>
                    </div>
                    <div class="rounded-2xl border border-gray-200 bg-gray-50 p-4">
                        <p class="text-xs font-medium text-gray-600">Eiwit per portie</p>
                        <p class="mt-1 text-2xl font-bold text-gray-900"><span id="proteinServing">—</span></p>
                        <p id="servingSize" class="mt-1 text-xs text-gray-500"></p>
                    </div>
                    <div class="rounded-2xl border border-orange-100 bg-orange-50 p-4 sm:col-span-2">
                        <p class="text-xs font-medium text-gray-600">Calorieën per 100 g/ml</p>
                        <p class="mt-1 text-2xl font-bold text-orange-800"><span id="calories100g">—</span></p>
                    </div>
                </div>

                <div id="alternative" class="hidden rounded-2xl border border-blue-100 bg-blue-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-blue-700">Lichter alternatief</p>
                    <div class="mt-3 flex items-center gap-3">
                        <img id="alternativeImage" src="" alt="" class="hidden h-14 w-14 rounded-xl object-contain bg-white">
                        <div class="min-w-0">
                            <p id="alternativeName" class="font-semibold text-gray-900"></p>
                            <p id="alternativeBrand" class="text-sm text-gray-500"></p>
                            <p class="mt-1 text-sm text-gray-600">
                                <strong id="alternativeCalories" class="text-gray-900"></strong>
                            </p>
                            <p id="alternativeDifference" class="mt-1 text-sm font-semibold text-green-700"></p>
                        </div>
                    </div>
                </div>

                <p id="noAlternative" class="hidden rounded-xl bg-gray-50 p-3 text-sm text-gray-500">
                    Geen vergelijkbaar
