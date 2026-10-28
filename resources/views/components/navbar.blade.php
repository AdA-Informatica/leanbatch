<nav class="fixed bottom-0 inset-x-0 z-50 flex items-center justify-around bg-green-700 py-2 text-gray-200
            md:inset-y-0 md:right-auto md:w-16 md:flex-col md:items-stretch md:justify-start md:gap-2 md:px-0 md:py-6
            lg:pb-16
            lg:group-data-[nav=expanded]/nav:w-52 lg:group-data-[nav=expanded]/nav:pb-6
            lg:group-data-nav-ready/nav:transition-[width] lg:group-data-nav-ready/nav:duration-200">
    <a href="{{ Route::has('home') ? route('home') : '#' }}"
       class="hidden md:flex -mt-4 mx-2 items-center justify-center rounded-xl border-4 border-green-700 bg-white p-0.5">
        <img src="{{ asset('images/logo.png') }}" alt="LeanBatch"
             class="mx-auto h-auto w-full lg:max-w-28">
    </a>

    {{-- Mobile --}}
    <div class="contents md:hidden">
        @foreach ($mobileItems as $item)
            @if (isset($item['children']))
                <div x-data="{ open: false }"
                     @click.outside="open = false"
                     @keydown.escape.window="open = false"
                     class="relative">
                    <button type="button"
                            @click="open = !open"
                            aria-label="{{ $item['label'] }}"
                            title="{{ $item['label'] }}"
                            :aria-expanded="open.toString()"
                            class="flex cursor-pointer rounded-full p-2 hover:text-white {{ $item['active'] ? 'bg-green-800 text-white' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 shrink-0" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                        </svg>
                    </button>

                    <div x-show="open"
                         x-cloak
                         x-transition.opacity
                         class="absolute bottom-full left-0 mb-3 min-w-48 rounded-lg bg-green-700 p-1 shadow-lg">
                        @foreach ($item['children'] as $child)
                            <a href="{{ $child['href'] }}"
                               class="flex items-center gap-3 rounded-lg p-2 hover:bg-green-800 hover:text-white
                                    {{ $child['active'] ? 'bg-green-800 text-white' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 shrink-0" fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $child['icon'] }}"/>
                                </svg>
                                <span>{{ $child['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @else
                <a href="{{ $item['href'] }}"
                   aria-label="{{ $item['label'] }}"
                   title="{{ $item['label'] }}"
                   class="flex rounded-full p-2 hover:text-white
                    {{ $item['label'] === 'Home' ? 'border-2 border-white' : '' }}
                    {{ $item['active'] ? 'bg-green-800 text-white' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 shrink-0" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                    </svg>
                </a>
            @endif
        @endforeach
    </div>

    {{-- Desktop --}}
    <div class="hidden md:contents">
        @foreach ($desktopItems as $item)
            <a href="{{ $item['href'] }}"
               aria-label="{{ $item['label'] }}"
               title="{{ $item['label'] }}"
               class="flex items-center gap-3 rounded-lg p-2 hover:text-white md:mx-2 md:justify-center
                   lg:group-data-[nav=expanded]/nav:justify-start lg:group-data-[nav=expanded]/nav:px-3
                   {{ $item['active'] ? 'text-white md:bg-green-800' : '' }}
                   {{ $item['end'] ? 'md:mt-auto lg:group-data-[nav=expanded]/nav:mr-14' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 shrink-0" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                </svg>
                <span class="hidden lg:group-data-[nav=expanded]/nav:inline">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </div>

    <div class="hidden lg:absolute lg:block lg:bottom-3 lg:right-3
                lg:group-data-[nav=expanded]/nav:bottom-6 lg:group-data-[nav=expanded]/nav:right-2">
        <button type="button"
                @click="navCollapsed = !navCollapsed"
                aria-label="Toggle menu"
                :aria-label="navCollapsed ? 'Expand menu' : 'Collapse menu'"
                :aria-expanded="(!navCollapsed).toString()"
                class="flex cursor-pointer justify-center rounded-lg bg-green-700 p-2 hover:bg-green-800 hover:text-white">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 shrink-0" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path class="group-data-[nav=expanded]/nav:hidden"
                      stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/>
                <path @class([
                    'hidden',
                    'group-data-[nav=expanded]/nav:block',
                ])
                      stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5"/>
            </svg>
        </button>
    </div>
</nav>
