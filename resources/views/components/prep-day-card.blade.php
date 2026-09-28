@props(['prepDay'])

@php
    $percent = round($prepDay['planned_meals'] / $prepDay['total_meals'] * 100);
    $date = $prepDay['date']->copy()->locale('nl');
@endphp

<div {{ $attributes->class('rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8') }}>
    <div class="flex items-start justify-between gap-4">
        <div>
            <p class="text-sm font-medium text-gray-500">Volgende prep-dag</p>
            <p class="mt-1 text-2xl font-semibold text-gray-900">{{ ucfirst($date->translatedFormat('l j F')) }}</p>
        </div>
        <span class="shrink-0 rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-800">
            @if ($prepDay['days_left'] === 0)
                Vandaag
            @elseif ($prepDay['days_left'] === 1)
                Morgen
            @else
                Over {{ $prepDay['days_left'] }} dagen
            @endif
        </span>
    </div>

    <div class="mt-8">
        <div class="flex items-baseline justify-between text-sm">
            <span class="text-gray-600">{{ $prepDay['planned_meals'] }} van {{ $prepDay['total_meals'] }} maaltijden gepland</span>
            <span class="font-semibold text-green-700">{{ $percent }}%</span>
        </div>
        <div class="mt-2 h-2.5 overflow-hidden rounded-full bg-gray-100"
             role="progressbar" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100">
            <div class="h-full rounded-full bg-green-600" style="width: {{ $percent }}%"></div>
        </div>
    </div>

    <a href="#" class="mt-6 inline-block text-sm font-semibold text-green-700 hover:text-green-800">
        Ontbrekende maaltijden plannen
    </a>
</div>
