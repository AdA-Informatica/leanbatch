<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'LeanBatch' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>
<body class="flex min-h-screen flex-col bg-stone-50 font-sans text-gray-900 antialiased">

<main class="flex-1">
    {{ $slot }}
</main>

<footer class="border-t border-gray-200 bg-white">
    <div
        class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-8 text-sm text-gray-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
        <p><span class="font-medium text-gray-700">LeanBatch</span> &middot; Recepten en meal prep voor sporters</p>
        <p>&copy; {{ date('Y') }} LeanBatch</p>
    </div>
</footer>

@livewireScripts
</body>
</html>
