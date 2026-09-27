<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LeanBatch')</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-950 text-gray-200">

<x-navbar />

<main class="pb-20 md:pb-0">
    @yield('content')
</main>

@vite('resources/js/app.js')
</body>
</html>
