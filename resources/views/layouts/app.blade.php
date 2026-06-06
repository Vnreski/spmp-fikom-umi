<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        
        <title>Sistem Penjaminan Mutu Pendidikan - FIKOM UMI</title>

        <link rel="shortcut icon" href="{{ asset('images/logo.png') }}">
        <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gradient-to-br from-slate-200 to-slate-300">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
            <footer class="bg-white border-t mt-10">

                <div class="max-w-7xl mx-auto px-6 py-4 text-center">

                    <h3 class="font-semibold">
                        Sistem Penjaminan Mutu Pendidikan
                    </h3>

                    <p class="text-gray-500 text-sm">
                        Fakultas Ilmu Komputer - Universitas Muslim Indonesia
                    </p>

                    <p class="text-gray-400 text-xs mt-2">
                        © 2026 All Rights Reserved
                    </p>

                </div>

            </footer>
        </div>
    </body>
</html>
