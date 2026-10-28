<!DOCTYPE html>
<html lang="nl">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <meta name="theme-color" content="#178236">

        <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">

        <link
            rel="apple-touch-icon"
            href="{{ asset('pwa-icons/icon-192.png') }}"
        >

        <title>@yield('title', 'LeanBatch')</title>
        @vite('resources/css/app.css')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    </head>

    <body class="bg-white text-black">
        @yield('content')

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

        @vite('resources/js/app.js')
    </body>

</html>
