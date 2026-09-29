{{-- resources/views/profile/show.blade.php --}}

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>PrepMate</title>
</head>

<body>


<div class="min-h-screen bg-gray-50">

    {{-- Header --}}
    <div class="bg-white border-b border-gray-100">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-green-700 flex items-center justify-center text-white font-bold text-lg">
                    P
                </div>
                <div>
                    <p class="text-xs font-medium text-green-700 tracking-wide">PREP SMARTER</p>
                    <h1 class="text-xl font-bold text-gray-900">PrepMate</h1>
                </div>
            </div>

            {{-- Placeholder voor avatar rechtsboven --}}
            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-800 font-semibold">
                B
            </div>
        </div>
    </div>

    {{-- Main content --}}
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Profiel header --}}
        <div class="text-center mb-10">
            <div class="mx-auto w-24 h-24 rounded-full bg-green-100 flex items-center justify-center text-green-800 text-3xl font-bold mb-4">
                B
            </div>

            <p class="text-sm font-medium text-green-700 tracking-wide mb-1">JOUW PROFIEL</p>
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">Boris van der Meer</h2>
            <p class="text-gray-500 mt-1">Sportief · meal prep enthousiast</p>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-3 gap-4 mb-10">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 text-center">
                <p class="text-2xl font-bold text-gray-900">24</p>
                <p class="text-xs text-gray-500 mt-1">maaltijden gepland</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 text-center">
                <p class="text-2xl font-bold text-gray-900">8</p>
                <p class="text-xs text-gray-500 mt-1">weken actief</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 text-center">
                <p class="text-2xl font-bold text-gray-900">42</p>
                <p class="text-xs text-gray-500 mt-1">producten bekeken</p>
            </div>
        </div>

        {{-- Menu items --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden divide-y divide-gray-100">

            {{-- Voorkeuren --}}
            <a href="#" class="flex items-center justify-between p-5 hover:bg-gray-50 transition">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-green-50 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Voorkeuren</p>
                        <p class="text-sm text-gray-500">Doelen, allergieën en porties</p>
                    </div>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>

            {{-- Over ML-schattingen --}}
            <a href="#" class="flex items-center justify-between p-5 hover:bg-gray-50 transition">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-green-50 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Over ML-schattingen</p>
                        <p class="text-sm text-gray-500">Hoe PrepMate voorspellingen maakt</p>
                    </div>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>

            {{-- Brondata --}}
            <a href="#" class="flex items-center justify-between p-5 hover:bg-gray-50 transition">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-green-50 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Brondata</p>
                        <p class="text-sm text-gray-500">Open Food Facts · mock service</p>
                    </div>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>

        </div>
    </div>
</div>

</body>
</html>
