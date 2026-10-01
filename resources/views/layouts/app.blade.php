<!DOCTYPE html>
<html lang="nl" class="group/nav" data-nav="expanded">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        (function () {
            let collapsed = false;
            try {
                collapsed = JSON.parse(localStorage.getItem('_x_nav_collapsed')) === true;
            } catch (e) {}
            document.documentElement.dataset.nav = collapsed ? 'collapsed' : 'expanded';
        })();
    </script>
    <title>@yield('title', 'LeanBatch')</title>
    @vite('resources/css/app.css')
    @livewireStyles
</head>
<body class="bg-white text-black"
      x-data="{ navCollapsed: $persist(false).as('nav_collapsed') }"
      x-effect="document.documentElement.dataset.nav = navCollapsed ? 'collapsed' : 'expanded'"
      x-init="$nextTick(() => requestAnimationFrame(() => document.documentElement.dataset.navReady = ''))">

<x-navbar />

<main class="pb-20 md:pb-0 md:pl-20
             lg:group-data-[nav=expanded]/nav:pl-60
             lg:group-data-nav-ready/nav:transition-[padding-left] lg:group-data-nav-ready/nav:duration-200">
    @yield('content')
    <footer class="border-t border-gray-200 bg-white">
        <div
            class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-8 text-sm text-gray-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <p><span class="font-medium text-gray-700">LeanBatch</span> &middot; Recepten en meal prep voor sporters</p>
            <p>&copy; {{ date('Y') }} LeanBatch</p>
        </div>
    </footer>
</main>

@livewireScripts

@vite('resources/js/app.js')
</body>
</html>
