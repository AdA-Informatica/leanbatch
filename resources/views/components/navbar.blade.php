<nav class="{{ $navCollapsed ? 'lg:w-16 lg:pb-16' : 'lg:w-52' }}
            fixed bottom-0 inset-x-0 z-50 flex items-center justify-around bg-green-700 py-2 text-gray-200
            md:inset-y-0 md:right-auto md:w-16 md:flex-col md:items-stretch md:justify-start md:gap-2 md:px-0 md:py-6">
    <a href="{{ Route::has('home') ? route('home') : '#' }}"
       class="hidden md:flex -mt-4 mx-2 items-center justify-center rounded-xl border-4 border-green-700 bg-white p-0.5">
        <img src="{{ asset('images/logo.png') }}" alt="LeanBatch"
             class="mx-auto h-auto w-full lg:max-w-28">
    </a>

    @foreach ($items as $item)
        <a href="{{ $item['href'] }}"
           aria-label="{{ $item['label'] }}"
           title="{{ $item['label'] }}"
           class="{{ $navCollapsed ? '' : 'lg:justify-start lg:px-3' }}
               {{ ! $navCollapsed && $item['end'] ? 'lg:mr-14' : '' }}
               flex items-center gap-3 rounded-lg p-2 hover:text-white md:mx-2 md:justify-center
               {{ $item['active'] ? 'text-white md:bg-green-800' : '' }}
               {{ $item['end'] ? 'md:mt-auto' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 shrink-0" fill="none" viewBox="0 0 24 24"
                 stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
            </svg>
            @unless ($navCollapsed)
                <span class="hidden lg:inline">{{ $item['label'] }}</span>
            @endunless
        </a>
    @endforeach

    <form method="POST" action="{{ route('nav.toggle') }}"
          class="{{ $navCollapsed ? 'lg:bottom-3 lg:right-3' : 'lg:bottom-6 lg:right-2' }} hidden lg:block lg:absolute">
        @csrf
        <button type="submit"
                aria-label="{{ $navCollapsed ? 'Expand menu' : 'Collapse menu' }}"
                class="flex cursor-pointer justify-center rounded-lg bg-green-700 p-2 hover:bg-green-800 hover:text-white">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 shrink-0" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="{{ $navCollapsed ? 'm8.25 4.5 7.5 7.5-7.5 7.5' : 'M15.75 19.5 8.25 12l7.5-7.5' }}"/>
            </svg>
        </button>
    </form>
</nav>
