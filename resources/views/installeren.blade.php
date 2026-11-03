@extends('layouts.app')

@section('title', 'LeanBatch installeren')

@section('content')
    <div class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
        <a href="{{ route('profile') }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 transition hover:text-green-700">
            <span aria-hidden="true">←</span> Terug naar profiel
        </a>

        <header class="mt-8 max-w-2xl">
            <p class="text-sm font-semibold text-green-700">LeanBatch als app</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-gray-900 sm:text-4xl">
                Installeren op jouw apparaat
            </h1>
            <p class="mt-4 text-base leading-7 text-gray-600">
                Dit gaat over de LeanBatch-applicatie, niet over je account.
                Met een PWA zet je LeanBatch op je beginscherm en open je de app sneller.
            </p>
        </header>

        <div class="mt-10 grid gap-4 sm:grid-cols-3">
            <article class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:col-span-2">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold text-green-700">01 · Computer</p>
                        <h2 class="mt-2 text-xl font-semibold text-gray-900">Webbrowser</h2>
                    </div>
                    <span class="text-3xl" aria-hidden="true">⌘</span>
                </div>
                <ol class="mt-6 grid gap-3 text-sm leading-6 text-gray-600 sm:grid-cols-3">
                    <li><strong class="mr-1 text-gray-900">1.</strong> Open LeanBatch in Chrome of Edge.</li>
                    <li><strong class="mr-1 text-gray-900">2.</strong> Klik op het installatie-icoon in de adresbalk.</li>
                    <li><strong class="mr-1 text-gray-900">3.</strong> Kies <strong>Installeren</strong>.</li>
                </ol>
            </article>

            <article class="rounded-2xl bg-green-700 p-6 text-white shadow-sm">
                <p class="text-sm font-semibold text-green-100">02 · iPhone</p>
                <h2 class="mt-2 text-xl font-semibold">Safari</h2>
                <ol class="mt-6 space-y-3 text-sm leading-6 text-green-50">
                    <li><strong class="mr-1 text-white">1.</strong> Open LeanBatch in Safari.</li>
                    <li><strong class="mr-1 text-white">2.</strong> Tik op de deelknop.</li>
                    <li><strong class="mr-1 text-white">3.</strong> Kies <strong>Zet op beginscherm</strong>.</li>
                </ol>
            </article>

            <article class="rounded-2xl border border-gray-200 bg-gray-50 p-6 sm:col-span-3">
                <div class="grid gap-6 sm:grid-cols-[0.7fr_1.3fr] sm:items-center">
                    <div>
                        <p class="text-sm font-semibold text-sky-700">03 · Android</p>
                        <h2 class="mt-2 text-xl font-semibold text-gray-900">Chrome</h2>
                    </div>
                    <ol class="grid gap-3 text-sm leading-6 text-gray-600 sm:grid-cols-3">
                        <li><strong class="mr-1 text-gray-900">1.</strong> Open LeanBatch in Chrome.</li>
                        <li><strong class="mr-1 text-gray-900">2.</strong> Tik op <strong>App installeren</strong> of op ⋮.</li>
                        <li><strong class="mr-1 text-gray-900">3.</strong> Bevestig met <strong>Installeren</strong>.</li>
                    </ol>
                </div>
            </article>
        </div>

        <section class="mt-10 border-t border-gray-200 pt-8">
            <h2 class="text-xl font-semibold text-gray-900">Wat betekent PWA?</h2>
            <div class="mt-4 grid gap-4 text-sm leading-6 text-gray-600 sm:grid-cols-3">
                <p><strong class="text-gray-900">Progressive Web App</strong> is een website die je kunt gebruiken als een app.</p>
                <p>Je hoeft niets uit een app store te downloaden. De installatie gebeurt vanuit je browser.</p>
                <p>Via het icoon op je beginscherm kom je direct terug bij LeanBatch.</p>
            </div>
        </section>
    </div>
@endsection
