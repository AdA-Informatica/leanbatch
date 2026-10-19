@extends('layouts.app')

@section('title', 'Scangeschiedenis')

@section('content')
<div class="mx-auto max-w-3xl space-y-8 px-4 py-10 sm:px-6 lg:px-8 lg:py-14">

    <div>
        <a href="{{ route('profile') }}" class="text-sm font-medium text-gray-500 transition hover:text-gray-800">
            ← Terug naar profiel
        </a>
    </div>

    <div class="text-center">
        <h1 class="text-2xl font-semibold tracking-tight text-gray-900 sm:text-3xl">
            Scangeschiedenis
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Producten die je eerder hebt gescand
        </p>
    </div>

    @if ($scans->isEmpty())
        <div class="rounded-2xl border border-gray-100 bg-white p-8 text-center text-sm text-gray-500 shadow-sm">
            Je hebt nog niets gescand. Ga naar Scannen om een product te scannen.
        </div>
    @else
        <div class="space-y-3">
            @foreach ($scans as $scan)
                <a href="{{ route('scan.history.show', $scan->id) }}"
                   class="flex items-center gap-4 rounded-2xl border border-green-100 bg-white p-4 shadow-sm transition hover:border-green-200 hover:bg-green-50/40">

                    @if ($scan->image)
                        <img src="{{ $scan->image }}"
                             alt=""
                             class="h-14 w-14 rounded-xl object-contain bg-gray-50">
                    @else
                        <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-green-50 text-xs font-medium text-green-700">
                            Scan
                        </div>
                    @endif

                    <div class="min-w-0 flex-1">
                        <p class="truncate font-medium text-gray-900">
                            {{ $scan->name ?? 'Onbekend product' }}
                        </p>
                        <p class="truncate text-sm text-gray-500">
                           {{ is_array($scan->brand) ? implode(', ', $scan->brand) : ($scan->brand ?: 'Geen merk') }}
                            ·
                        {{ $scan->created_at?->timezone('Europe/Amsterdam')->format('d-m-Y H:i') }}
                        </p>
                    </div>

                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            @endforeach
        </div>
    @endif

</div>
@endsection

