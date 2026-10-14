<div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm">
    @php($editId = session('recipe_edit.id'))

    <div class="flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-900">
            Receptmandje ({{ count($items) }})
        </h2>

        @if (count($items) > 0)
            <button type="button" wire:click="clear"
                    class="cursor-pointer text-sm text-gray-500 hover:text-gray-700">
                Leegmaken
            </button>
        @endif
    </div>

    @if (empty($this->items))
        <p class="mt-3 text-sm text-gray-500">
            Nog geen ingrediënten gekozen. Voeg ze toe vanuit de zoekresultaten.
        </p>
    @else
        <ul class="mt-3 divide-y divide-gray-100">
            @foreach ($items as $item)
                <li wire:key="basket-{{ $item['code'] }}" class="flex items-center justify-between gap-3 py-2">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-medium text-gray-900">{{ $item['name'] }}</p>
                        @if (!empty($item['brand']))
                            <p class="truncate text-xs text-gray-500">{{ $item['brand'] }}</p>
                        @endif
                    </div>

                    <button type="button" wire:click="remove('{{ $item['code'] }}')"
                            class="cursor-pointer text-sm text-red-600 hover:text-red-800">
                        Verwijderen
                    </button>
                </li>
            @endforeach
            @if ($editId)
                <a href="{{ route('recipes.edit', ['recipe' => $editId, 'resume' => 1]) }}"
                   class="mt-4 block w-full rounded-lg bg-green-700 px-4 py-2 text-center text-sm font-semibold text-white hover:bg-green-800">
                    Terug naar recept
                </a>
            @else
                <a href="{{ route('recipes.create') }}"
                   class="mt-4 block w-full rounded-lg bg-green-700 px-4 py-2 text-center text-sm font-semibold text-white hover:bg-green-800">
                    Recept maken
                </a>
            @endif
        </ul>
    @endif
</div>
