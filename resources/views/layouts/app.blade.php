<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Cakra Sabana | @yield('title')</title>

    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>

<body class="bg-gray-100 text-gray-800">

    {{-- ========================================= --}}
    {{--                NAVBAR                    --}}
    {{-- ========================================= --}}
    @include('components.navbar')

    {{-- FLASH MESSAGE --}}
@if(session('success'))
    <div class="max-w-7xl mx-auto mt-4 px-6">
        <div 
            x-data="{ show: true }"
            x-show="show"
            x-transition
            class="bg-green-100 border-l-4 border-green-600 text-green-800
                   p-4 rounded-lg shadow relative"
        >
            {{ session('success') }}

            <button @click="show = false"
                class="absolute top-2 right-3 text-green-700 font-bold text-xl">
                ×
            </button>
        </div>
    </div>
@endif

    {{-- Script setelah navbar agar DOM sudah siap --}}
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const navbar = document.getElementById("navbar");
            const logoText = document.getElementById("logo-text");
            const navMenu = document.getElementById("nav-menu");

            if (!navbar || !logoText || !navMenu) return; // safety

            const links = navMenu.querySelectorAll("a");

            window.addEventListener("scroll", () => {
                if (window.scrollY > 60) {
                    // Navbar solid + shadow
                    navbar.classList.remove("bg-transparent");
                    navbar.classList.add("bg-white", "shadow-lg", "backdrop-blur-xl");

                    // Logo gelap
                    logoText.classList.remove("text-white");
                    logoText.classList.add("text-gray-900");

                    // Link menu gelap
                    links.forEach(a => {
                        a.classList.remove("text-white", "hover:text-green-300");
                        a.classList.add("text-gray-800", "hover:text-green-600");
                    });

                } else {
                    // Kembali transparan (tapi lebih solid untuk premium look)
                    navbar.classList.add("bg-white/90", "backdrop-blur-md");
                    navbar.classList.remove("shadow-lg");

                    logoText.classList.add("text-white");
                    logoText.classList.remove("text-gray-900");

                    links.forEach(a => {
                        a.classList.add("text-white", "hover:text-green-300");
                        a.classList.remove("text-gray-800", "hover:text-green-600");
                    });
                }
            });
        });
    </script>

    {{-- ========================================= --}}
    {{--                KONTEN HALAMAN             --}}
    {{-- ========================================= --}}
    <main class="pt-32">
        @yield('content')
    </main>

    {{-- ========================================= --}}
    {{--                  FOOTER                   --}}
    {{-- ========================================= --}}
    @include('components.footer')


        {{-- 🔥 ALPINE JS (WAJIB UNTUK ALERT) --}}
    <script src="//unpkg.com/alpinejs" defer></script>
    
</body>
</html>
