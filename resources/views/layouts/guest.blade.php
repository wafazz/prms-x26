<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Spaceship X26 — PRMS</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-900">
            <div class="text-center mb-4">
                <h1 class="text-3xl font-bold text-amber-400">Spaceship X26</h1>
                <p class="text-gray-400 text-sm mt-1">Passenger Resource Management System</p>
            </div>

            <div class="w-full sm:max-w-md mt-2 px-6 py-4 bg-gray-800 border border-gray-700 shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>

            <p class="text-gray-600 text-xs mt-6">Earth &rarr; Mars | Settlement Mission</p>
        </div>
    </body>
</html>
