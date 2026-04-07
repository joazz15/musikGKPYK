<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Musik GKP Jogja') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased bg-gray-100">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">

        <!-- Logo + Judul -->
        <div class="text-center">
            <a href="/">
                <!-- Logo sendiri -->
                <img src="{{ asset('images/yog.png') }}" alt="Logo Musik GKP Jogja" class="w-20 h-20 mx-auto" />
            </a>
            <h1 class="mt-4 text-3xl font-bold text-gray-900">Pelayanan Musik GKP Jogja</h1>
            <p class="mt-1 text-gray-600">Selamat datang!</p>
        </div>

        <!-- Form container -->
        <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
            {{ $slot }}
        </div>
    </div>
</body>
</html>