<!DOCTYPE html>
<html lang="nl" class="group/nav" data-nav="expanded">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#178236">

    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">

    <link
        rel="apple-touch-icon"
        href="{{ asset('icons/icon-192.png') }}"
    >
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        // Zet de navbar-staat vóór de eerste paint (voorkomt flits).
        // Key moet gelijk zijn aan $persist(...).as('nav_collapsed') op <body>.
        (function () {
            let collapsed = false;
            try {
                collapsed = JSON.parse(localStorage.getItem('nav_collapsed')) === true;
            } catch (e) {
                // Geen localStorage of ongeldige JSON: standaard expanded
            }
            document.documentElement.dataset.nav = collapsed ? 'collapsed' : 'expanded';
        })();
    </script>
    <title>@yield('title', 'LeanBatch')</title>
    @vite('resources/css/app.css')
    @livewireStyles
</head>

{{-- Opgeslagen in localStorage onder 'nav_collapsed' (zie head-script) --}}
{{-- x-effect houdt data-nav synchroon na het laden --}}
{{-- data-nav-ready zet transities pas aan na de eerste paint --}}
<body class="bg-white text-black"
      x-data="{ navCollapsed: $persist(false).as('nav_collapsed') }"
      x-effect="document.documentElement.dataset.nav = navCollapsed ? 'collapsed' : 'expanded'"
      x-init="$nextTick(() => requestAnimationFrame(() => document.documentElement.dataset.navReady = ''))">

<x-navbar />

<div class="flex min-h-screen flex-col pb-20 md:pb-0 md:pl-20
            lg:group-data-[nav=expanded]/nav:pl-60
            lg:group-data-nav-ready/nav:transition-[padding-left] lg:group-data-nav-ready/nav:duration-200">
    <main class="flex-1">
        @yield('content')
    </main>

    <x-footer />
</div>

<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', async () => {
            try {
                const registration = await navigator.serviceWorker.register(
                    @json(asset('sw.js'))
                );

                console.log(
                    'LeanBatch service worker registered:',
                    registration.scope
                );
            } catch (error) {
                console.error(
                    'LeanBatch service worker registration failed:',
                    error
                );
            }
        });
    }
</script>

@livewireScripts

@vite('resources/js/app.js')
</body>
</html>
