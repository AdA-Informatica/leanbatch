<form wire:submit="save" class="space-y-8">
    <h1 class="text-xl font-semibold text-gray-900">
        {{ $recipeId ? 'Recept bewerken' : 'Recept maken' }}
    </h1>

    {{-- Titel van het recept --}}
    <div>
        <label for="title" class="block text-sm font-medium text-gray-700">
            Titel
        </label>

        <input
            type="text"
            id="title"
            wire:model="title"
            maxlength="100"
            placeholder="Bijv. Kip met rijst"
            class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-green-700"
        >

        @error('title')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Dieettype --}}
    <div>
        <label for="diet" class="block text-sm font-medium text-gray-700">
            Dieettype
        </label>

        <select
            id="diet"
            wire:model="diet"
            class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-700"
            required
        >
            <option value="">Kies een dieettype</option>
            <option value="vegan">Vegan</option>
            <option value="vegetarisch">Vegetarisch</option>
            <option value="vis">Vis</option>
            <option value="vlees">Vlees</option>
        </select>

        @error('diet')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Tags voor de aanbevelingen --}}
    <div>
        <h2 class="text-sm font-medium text-gray-700">Tags</h2>

        <p class="mt-1 text-sm text-gray-500">
            Kies minimaal één tag die bij je recept past. De tags helpen om
            recepten met elkaar te vergelijken.
        </p>

        <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3">
            @forelse ($availableTags as $tag)
                <label
                    wire:key="recipe-tag-{{ $tag }}"
                    class="flex cursor-pointer items-center gap-2 rounded-lg border border-gray-200 p-3 text-sm hover:bg-green-50"
                >
                    <input
                        type="checkbox"
                        wire:model="tags"
                        value="{{ $tag }}"
                        class="rounded border-gray-300 text-green-700 focus:ring-green-700"
                    >

                    <span>
                        {{ ucfirst(str_replace(['-', '_'], ' ', $tag)) }}
                    </span>
                </label>
            @empty
                <p class="col-span-full text-sm text-amber-700">
                    Er zijn nog geen bestaande tags beschikbaar.
                </p>
            @endforelse
        </div>

        @error('tags')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror

        @error('tags.*')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Ingrediënten en hoeveelheden --}}
    <div>
        <h2 class="mb-3 text-sm font-medium text-gray-700">Ingrediënten</h2>

        <div class="rounded-2xl border border-gray-200 bg-white">
            <ul class="divide-y divide-gray-100">
                @foreach ($items as $code => $item)
                    <li
                        wire:key="line-{{ $code }}"
                        class="flex flex-wrap items-start gap-3 p-4"
                    >
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium text-gray-900">
                                {{ $item['name'] }}
                            </p>

                            @if (!empty($item['brand']))
                                <p class="truncate text-xs text-gray-500">
                                    {{ $item['brand'] }}
                                </p>
                            @endif
                        </div>

                        <div>
                            <div class="flex gap-2">
                                <input
                                    type="number"
                                    step="any"
                                    min="0"
                                    wire:model="lines.{{ $code }}.quantity"
                                    aria-label="Hoeveelheid {{ $item['name'] }}"
                                    placeholder="0"
                                    class="w-24 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-700"
                                >

                                <select
                                    wire:model="lines.{{ $code }}.unit"
                                    aria-label="Eenheid {{ $item['name'] }}"
                                    class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-700"
                                >
                                    <option value="g">g</option>
                                    <option value="ml">ml</option>
                                    <option value="stuk">stuk</option>
                                </select>
                            </div>

                            @error('lines.' . $code . '.quantity')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                            @enderror

                            @error('lines.' . $code . '.unit')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                            @enderror
                        </div>

                        @if ($recipeId && count($items) > 1)
                            <button
                                type="button"
                                wire:click="removeItem('{{ $code }}')"
                                class="cursor-pointer py-2 text-sm text-red-600 hover:text-red-800"
                            >
                                Verwijderen
                            </button>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>

        @error('lines')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror

        @if ($recipeId)
            <button
                type="button"
                wire:click="addIngredients"
                class="mt-3 cursor-pointer text-sm font-medium text-green-700 hover:text-green-800"
            >
                + Ingrediënten toevoegen
            </button>
        @endif
    </div>

    <div class="flex items-center gap-4">
        <button
            type="submit"
            wire:loading.attr="disabled"
            wire:target="save"
            class="cursor-pointer rounded-lg bg-green-700 px-5 py-3 text-sm font-semibold text-white hover:bg-green-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2 disabled:opacity-50"
        >
            <span wire:loading.remove wire:target="save">
                {{ $recipeId ? 'Wijzigingen opslaan' : 'Recept opslaan' }}
            </span>
            <span wire:loading wire:target="save">Opslaan...</span>
        </button>

        @if ($recipeId)
            <a
                href="{{ route('recipes') }}"
                class="text-sm text-gray-500 hover:text-gray-700"
            >
                Annuleren
            </a>
        @else
            <a
                href="{{ route('ingredients') }}"
                class="text-sm text-gray-500 hover:text-gray-700"
            >
                Terug naar ingrediënten
            </a>
        @endif
    </div>
</form>
