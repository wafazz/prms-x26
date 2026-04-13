<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Spaceship X26 — PRMS</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-[#0f1229] pt-16">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-[#1a1f37] shadow border-b border-[#2a2f47]">
                    <div class="mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="mx-auto mt-4 px-4 sm:px-6 lg:px-8">
                    <div class="bg-green-600 text-white px-4 py-3 rounded-lg shadow">{{ session('success') }}</div>
                </div>
            @endif
            @if(session('error'))
                <div class="mx-auto mt-4 px-4 sm:px-6 lg:px-8">
                    <div class="bg-red-600 text-white px-4 py-3 rounded-lg shadow">{{ session('error') }}</div>
                </div>
            @endif

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
