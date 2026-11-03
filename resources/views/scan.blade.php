@extends('layouts.app')

@section('title', 'Productscanner')

@section('content')
<div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 sm:py-12 lg:px-8">

    <div class="mb-7 max-w-xl">
        <div>
            <p class="text-sm font-medium text-green-700">Productscanner</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-gray-950 sm:text-4xl">
                Scan je product
            </h1>
            <p class="mt-2 text-base leading-6 text-gray-500">
                Houd een barcode voor de camera. We zoeken automatisch de juiste productinformatie.
            </p>
        </div>
    </div>

    <section>
        <div class="mb-3 flex items-center justify-between px-1">
            <p class="text-sm font-medium text-gray-700">Camera</p>
            <p class="text-xs text-gray-400">Automatisch scannen</p>
        </div>

        <div class="relative overflow-hidden rounded-[1.75rem] bg-gray-950 p-2 shadow-xl shadow-gray-200/60">
            <div id="reader" class="relative min-h-80 w-full overflow-hidden rounded-[1.35rem] bg-gray-950 sm:min-h-96">
                    <div id="videoMount" class="absolute inset-0"></div>
                    <div id="scanOverlay" class="pointer-events-none absolute inset-0 hidden">
                        <div id="detectionBox" class="absolute hidden rounded-lg border-2 border-green-300 bg-green-300/10 shadow-[0_0_0_1px_rgba(187,247,208,0.25),0_0_24px_rgba(74,222,128,0.3)] transition-[left,top,width,height,transform] duration-150 ease-out">
                            <span id="detectionSpinner" class="hidden h-6 w-6 animate-spin rounded-full border-2 border-green-100/40 border-t-green-200"></span>
                        </div>
                    </div>
                    <div id="emptyState" class="absolute inset-0 flex flex-col items-center justify-center px-6 text-center text-white">
                        <p class="text-sm font-semibold">Klaar om te scannen?</p>
                        <p class="mt-1 text-xs text-gray-400">Je camera wordt hier geopend</p>
                    </div>
                </div>
            </div>

        <div class="mt-5 flex items-start gap-3 border-l-2 border-green-500 pl-4">
            <div>
                <p class="text-sm font-medium text-gray-900">Richt op de barcode</p>
                <p class="mt-1 max-w-lg text-sm leading-5 text-gray-500">
                    Zorg voor voldoende licht en houd het product even stil. De scanner opent automatisch de voedingsinformatie.
                </p>
            </div>
        </div>
    </section>

</div>

@endsection
