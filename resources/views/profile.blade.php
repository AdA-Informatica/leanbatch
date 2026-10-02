@extends('layouts.app')

@section('title', 'Profiel')

@section('content')
    <div class="mx-auto max-w-5xl space-y-10 px-4 py-10 sm:px-6 lg:px-8 lg:py-16">

        <section class="text-center">
            <div class="mx-auto mb-4 flex h-24 w-24 items-center justify-center rounded-full bg-green-100 text-3xl font-bold text-green-800">
                B
            </div>
            <p class="mb-1 text-sm font-medium tracking-wide text-green-700">JOUW PROFIEL</p>
            <h1 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">{{ auth()->user()->getFullName() }}</h1>
            <p class="mt-1 text-gray-500">Sportief · meal prep enthousiast</p>
        </section>

        <section class="grid grid-cols-3 gap-4">
            <div class="rounded-2xl border border-gray-100 bg-white p-4 text-center shadow-sm">
                <p class="text-2xl font-bold text-gray-900">24</p>
                <p class="mt-1 text-xs text-gray-500">maaltijden gepland</p>
            </div>
            <div class="rounded-2xl border border-gray-100 bg-white p-4 text-center shadow-sm">
                <p class="text-2xl font-bold text-gray-900">8</p>
                <p class="mt-1 text-xs text-gray-500">weken actief</p>
            </div>
            <div class="rounded-2xl border border-gray-100 bg-white p-4 text-center shadow-sm">
                <p class="text-2xl font-bold text-gray-900">42</p>
                <p class="mt-1 text-xs text-gray-500">producten bekeken</p>
            </div>
        </section>

        <section class="border-gray-100 overflow-hidden rounded-2xl border bg-white shadow-lg">

            <a href="#" class="flex items-center justify-between p-5 transition hover:bg-gray-50">
                <div class="flex items-center gap-4">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-50">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Voorkeuren</p>
                        <p class="text-sm text-gray-500">Doelen, allergieën en porties</p>
                    </div>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>

            <a href="#" class="flex items-center justify-between p-5 transition hover:bg-gray-50">
                <div class="flex items-center gap-4">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-50">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548-.707m2.828 9.9a5 5 0 11-7.072 0l.548-.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Over ML-schattingen</p>
                        <p class="text-sm text-gray-500">Hoe PrepMate voorspellingen maakt</p>
                    </div>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>

            <a href="#" class="flex items-center justify-between p-5 transition hover:bg-gray-50">
                <div class="flex items-center gap-4">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-50">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0v0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Brondata</p>
                        <p class="text-sm text-gray-500">Open Food Facts · mock service</p>
                    </div>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>

        </section>

        <form method="post" action="/logout" class="border-gray-100 overflow-hidden rounded-2xl border bg-white shadow-lg cursor-pointer">

            <button type="submit" class="w-full flex items-center justify-between p-5 transition hover:bg-gray-50 cursor-pointer">
                <div class="flex items-center gap-4">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-50">
                        <svg class="fill-green-700 h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M11.25 19a.75.75 0 0 1 .75-.75h6a.25.25 0 0 0 .25-.25V6a.25.25 0 0 0-.25-.25h-6a.75.75 0 0 1 0-1.5h6c.966 0 1.75.784 1.75 1.75v12A1.75 1.75 0 0 1 18 19.75h-6a.75.75 0 0 1-.75-.75"/><path d="M15.612 13.115a1 1 0 0 1-1 1H9.756q-.035.533-.086 1.066l-.03.305a.718.718 0 0 1-1.025.578a16.8 16.8  0 0 1-4.885-3.539l-.03-.031a.72.72 0 0 1 0-.998l.03-.031a16.8 16.8 0 0 1 4.885-3.539a.718.718 0 0 1 1.025.578l.03.305q.051.532.086 1.066h4.856a1 1 0 0 1 1 1z"/></svg>
                    </div>
                    <div>
                        <p class="text-left font-medium text-gray-900">Uitloggen</p>
                        <p class="text-sm text-gray-500">Uitloggen uit je account</p>
                    </div>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </form>
    </div>
@endsection
