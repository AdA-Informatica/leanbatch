@props(['recipe'])

<section class="group flex h-full flex-col overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:shadow-lg">
    @if ($recipe['cover'])
        <img
            src="{{ $recipe['cover'] }}"
            alt="{{ $recipe['title'] }}"
            loading="lazy"
            class="aspect-video w-full object-cover transition duration-300 group-hover:scale-[1.02]"
        >
    @else
        <div class="flex aspect-video w-full items-center justify-center bg-green-50 text-green-700">
            Geen afbeelding beschikbaar
        </div>
    @endif

    <div class="flex flex-1 flex-col gap-4 p-5">
        <h3 class="line-clamp-2 text-lg font-semibold leading-snug text-gray-900">
            {{ $recipe['title'] }}
        </h3>

        @if ($recipe['preview'] !== '')
            <p class="text-sm leading-6 text-gray-500">
                {{ $recipe['preview'] }}@if ($recipe['extra'] > 0), +{{ $recipe['extra'] }}@endif
            </p>
        @endif

        @if ($recipe['tags'] !== [])
            <div class="flex flex-wrap gap-2">
                @foreach ($recipe['tags'] as $tag)
                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs text-gray-700">
                        {{ $tag }}
                    </span>
                @endforeach
            </div>
        @endif

        @if ($recipe['reasons'] !== [])
            <div class="space-y-2">
                <div class="flex flex-wrap gap-2">
                    @foreach ($recipe['reasons'] as $reason)
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-green-200 bg-green-50 px-3 py-1 text-xs font-semibold text-green-800">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.7 5.3a1 1 0 0 1 0 1.4l-7.5 7.5a1 1 0 0 1-1.4 0L3.3 9.7a1 1 0 1 1 1.4-1.4l3.8 3.8 6.8-6.8a1 1 0 0 1 1.4 0Z" clip-rule="evenodd" />
                            </svg>
                            {{ $reason }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="mt-auto flex flex-nowrap items-stretch gap-2">
            <a
                href="{{ route('recommendations.recipe', $recipe['id']) }}"
                class="flex min-w-0 flex-1 items-center justify-center gap-1.5 rounded-full bg-green-700 px-2 py-2.5 text-xs font-semibold text-white transition hover:bg-green-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2">
                <span>Bekijken</span>
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M7.2 3.8a.75.75 0 0 1 1.06 0l6 5.67a.75.75 0 0 1 0 1.09l-6 5.67a.75.75 0 1 1-1.03-1.09L12.65 10 7.2 4.89a.75.75 0 0 1 0-1.09Z" clip-rule="evenodd" />
                </svg>
            </a>

            <form action="{{ route('recommendations.recipe.ignore', $recipe['id']) }}" method="POST" class="min-w-0 flex-1">
                @csrf

                <button
                    type="submit"
                    class="cursor-pointer flex w-full min-w-0 items-center justify-center gap-1.5 rounded-full border border-red-200 bg-white px-2 py-2.5 text-xs font-semibold text-red-700 shadow-sm shadow-red-100 transition hover:border-red-300 hover:bg-red-50 hover:shadow-md hover:shadow-red-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-400 focus-visible:ring-offset-2">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M4.22 4.22a.75.75 0 0 1 1.06 0L10 8.94l4.72-4.72a.75.75 0 1 1 1.06 1.06L11.06 10l4.72 4.72a.75.75 0 1 1-1.06 1.06L10 11.06l-4.72 4.72a.75.75 0 1 1-1.06-1.06L8.94 10 4.22 5.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                    </svg>
                    <span class="text-center leading-tight">Negeren</span>
                </button>
            </form>
        </div>

        <p class="border-t border-gray-100 pt-3 text-xs text-gray-400">
            Model {{ $recipe['model_version'] }}
        </p>
    </div>
</section>
