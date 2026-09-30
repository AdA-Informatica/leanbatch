<nav class="fixed bottom-0 inset-x-0 z-50 flex items-center justify-around bg-green-700 py-2 text-gray-200
            md:inset-y-0 md:right-auto md:w-16 md:flex-col md:items-stretch md:justify-start md:gap-2 md:px-0 md:py-6
            lg:w-52">
    <a href="{{ Route::has('home') ? route('home') : '#' }}"
       class="hidden md:flex -mt-6 items-center justify-center bg-white">
        <img src="{{ asset('images/logo.png') }}" alt="LeanBatch" class="h:auto lg:w-28">
    </a>

    @foreach ($items as $item)
        <a href="{{ $item['href'] }}"
           aria-label="{{ $item['label'] }}"
           title="{{ $item['label'] }}"
           class="flex items-center gap-3 rounded-lg p-2 hover:text-white md:mx-2 md:justify-center lg:justify-start lg:px-3
               {{ $item['active'] ? 'text-white md:bg-green-800' : '' }}
               {{ $item['end'] ? 'md:mt-auto' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 shrink-0" fill="none" viewBox="0 0 24 24"
                 stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
            </svg>
            <span class="hidden lg:inline">{{ $item['label'] }}</span>
        </a>
    @endforeach
</nav>
