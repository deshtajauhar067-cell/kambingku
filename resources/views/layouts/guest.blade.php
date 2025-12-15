<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <div class="min-h-screen grid grid-cols-1 md:grid-cols-2">

        <!-- BAGIAN KIRI (GAMBAR) -->
        <div class="hidden md:flex items-center justify-center bg-gray-100">
            <img src="{{ asset('image/mini.jpg') }}"
                 class="w-full h-full object-cover rounded-r-3xl shadow-xl animate-fadeIn"
                 alt="Auth Image">
        </div>

        <!-- BAGIAN KANAN (FORM) -->
        <div class="flex items-center justify-center p-10 bg-white shadow-xl animate-slideUp">
            <div class="w-full max-w-lg">
                {{ $slot }}
            </div>
        </div>

    </div>

    <!-- Animasi -->
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(1.05); }
            to { opacity: 1; transform: scale(1); }
        }
        .animate-fadeIn {
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-slideUp {
            animation: slideUp 0.8s ease-out;
        }
    </style>

</body>
</html>
