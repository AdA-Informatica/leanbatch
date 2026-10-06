<form wire:submit="save" class="space-y-8">
    <h1 class="text-xl font-semibold text-gray-900">Recept maken</h1>

    <div>
        <label for="title" class="block text-sm font-medium text-gray-700">Titel</label>
        <input type="text" id="title" wire:model="title" maxlength="100"
               placeholder="Bijv. Kip met rijst"
               class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-green-700">
        @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <h2 class="mb-3 text-sm font-medium text-gray-700">Ingrediënten</h2>

        <div class="rounded-2xl border border-gray-200 bg-white">
            <ul class="divide-y divide-gray-100">
                @foreach ($items as $code => $item)
                    <li wire:key="line-{{ $code }}" class="flex flex-wrap items-start gap-3 p-4">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium text-gray-900">{{ $item['name'] }}</p>
                            @if (!empty($item['brand']))
                                <p class="truncate text-xs text-gray-500">{{ $item['brand'] }}</p>
                            @endif
                        </div>

                        <div>
                            <div class="flex gap-2">
                                <input type="number" step="any" min="0"
                                       wire:model="lines.{{ $code }}.quantity"
                                       aria-label="Hoeveelheid {{ $item['name'] }}" placeholder="0"
                                       class="w-24 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-700">
                                <select wire:model="lines.{{ $code }}.unit"
                                        aria-label="Eenheid {{ $item['name'] }}"
                                        class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-700">
                                    <option value="g">g</option>
                                    <option value="ml">ml</option>
                                    <option value="stuk">stuk</option>
                                </select>
                            </div>
                            @error('lines.' . $code . '.quantity')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="flex items-center gap-4">
        <button type="submit"
                class="cursor-pointer rounded-lg bg-green-700 px-5 py-3 text-sm font-semibold text-white hover:bg-green-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2">
            Recept opslaan
        </button>
        <a href="{{ route('ingredients') }}" class="text-sm text-gray-500 hover:text-gray-700">
            Terug naar ingrediënten
        </a>
    </div>
</form>
