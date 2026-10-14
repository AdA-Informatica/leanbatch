@props(['prepDay'])

<div {{ $attributes->class('rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8') }}>
    <div class="flex items-start justify-between gap-4">
        <div>
            <p class="text-sm font-medium text-gray-500">Volgende prep-dag</p>
            <p class="mt-1 text-2xl font-semibold text-gray-900">{{ ucfirst($prepDay['date']->locale('nl-NL')->translatedFormat('l j F')) }}</p>
        </div>
        <span class="shrink-0 rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-800">
            @if ($prepDay['daysLeft'] === 0)
                Vandaag
            @elseif ($prepDay['daysLeft'] === 1)
                Morgen
            @else
                Over {{ $prepDay['daysLeft'] }} dagen
            @endif
        </span>
    </div>
</div>
