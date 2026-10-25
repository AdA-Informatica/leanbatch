@props(['ingredient'])

@isset($ingredient['prep_score'])
    <div x-data="{ open: false }" class="text-sm">
        <button type="button"
                @click="open = !open"
                :aria-expanded="open"
                class="inline-flex cursor-pointer items-center gap-1 rounded-full px-2.5 py-1 text-xs font-semibold {{ $ingredient['prep_score_tone'] }} focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2">
            Prep-score {{ $ingredient['prep_score'] }}/100
            <span aria-hidden="true" x-text="open ? '▲' : '▼'"></span>
        </button>

        <ul x-show="open" x-cloak class="mt-2 space-y-2">
            @foreach ($ingredient['prep_score_parts'] as $part)
                <li>
                    <div class="flex justify-between text-xs font-medium text-gray-700">
                        <span>{{ $part['label'] }}</span>
                        <span>{{ $part['points'] }}/{{ $part['max'] }}</span>
                    </div>
                    <div class="mt-1 h-1.5 rounded-full bg-gray-200" aria-hidden="true">
                        <div class="h-1.5 rounded-full bg-green-600" style="width: {{ $part['percent'] }}%"></div>
                    </div>
                    <p class="mt-1 text-xs text-gray-500">{{ $part['reason'] }}</p>
                </li>
            @endforeach
        </ul>
    </div>
@endisset
