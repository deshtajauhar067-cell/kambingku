<nav id="navbar" class="fixed top-0 left-0 w-full z-50 bg-transparent">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

        <!-- Logo -->
        <div class="flex items-center gap-2">
            <img src="{{ asset('image/baru.png') }}" class="w-8" alt="Logo">
            <span class="text-xl font-bold text-gray-800">Cakra Sabana</span>
        </div>

        <!-- Menu -->
        <ul class="hidden md:flex gap-6 text-sm font-semibold">
            <li>
                <a href="{{ route('home') }}"
                   class="pb-2 border-b-2 transition-all 
                   {{ request()->routeIs('home') 
                       ? 'text-green-600 border-green-600' 
                       : 'text-gray-800 border-transparent hover:text-green-600 hover:border-green-600' }}">
                   Beranda
                </a>
            </li>

            <li>
                <a href="{{ route('products.index') }}"
                   class="pb-2 border-b-2 transition-all 
                   {{ request()->routeIs('products.index') 
                       ? 'text-green-600 border-green-600' 
                       : 'text-gray-800 border-transparent hover:text-green-600 hover:border-green-600' }}">
                   Katalog
                </a>
            </li>

            <li>
                <a href="{{ route('about') }}"
                   class="pb-2 border-b-2 transition-all 
                   {{ request()->routeIs('about') 
                       ? 'text-green-600 border-green-600' 
                       : 'text-gray-800 border-transparent hover:text-green-600 hover:border-green-600' }}">
                   Tentang
                </a>
            </li>

            <li>
                <a href="{{ route('contact') }}"
                   class="pb-2 border-b-2 transition-all 
                   {{ request()->routeIs('contact') 
                       ? 'text-green-600 border-green-600' 
                       : 'text-gray-800 border-transparent hover:text-green-600 hover:border-green-600' }}">
                   Kontak
                </a>
            </li>

            {{-- Pesanan khusus buyer --}}
            @auth
              @if(auth()->check() && auth()->user()->role == 'seller')
<li>
    <a href="{{ route('seller.orders.index') }}"
        class="pb-2 border-b-2 transition-all
        {{ request()->routeIs('seller.orders.index')
            ? 'text-green-600 border-green-600'
            : 'text-gray-800 border-transparent hover:text-green-600 hover:border-green-600' }}">

        Orderan Masuk

        @php
            $notif = \App\Models\Order::where('seller_id', auth()->id())
                        ->where('status', 'pending')
                        ->count();
        @endphp

        @if ($notif > 0)
            <span class="ml-2 bg-red-600 text-white px-2 py-0.5 rounded text-xs">
                {{ $notif }}
            </span>
        @endif
    </a>
</li>
@endif

            @endauth
        </ul>

        {{-- Auth --}}
        <div class="hidden md:flex items-center gap-4">

            @auth
                @php
                    $dashboardRoute = auth()->user()->role === 'admin'
                        ? 'admin.dashboard'
                        : (auth()->user()->role === 'seller'
                            ? 'seller.dashboard'
                            : 'buyer.dashboard');
                @endphp

                <a href="{{ route($dashboardRoute) }}" class="text-gray-800 hover:text-green-500">
                    Dashboard — {{ auth()->user()->name }}
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-gray-800 hover:text-green-500">Login</a>
                <a href="{{ route('register') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">Daftar</a>
            @endauth

        </div>

    </div>
</nav>
