@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-6 mt-32">

    {{-- Judul --}}
    <h1 class="text-4xl font-extrabold mb-10 text-gray-900">
        Seller Dashboard
    </h1>

    {{-- Notifikasi Order --}}
    @if ($newOrders > 0)
        <div class="mb-10 p-5 bg-yellow-100 border-l-4 border-yellow-600 text-yellow-800 
                    rounded-xl shadow-md">
            🔔 <strong>{{ $newOrders }}</strong> pesanan baru menunggu konfirmasi.
        </div>
    @endif

    {{-- Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">

        {{-- Produk Saya --}}
        <div class="p-6 bg-gradient-to-r from-yellow-300 to-yellow-400 text-gray-900 
                    rounded-2xl shadow-lg hover:shadow-xl transition">
            <h2 class="text-lg font-semibold opacity-80">Jumlah Produk Saya</h2>
            <p class="text-5xl font-extrabold mt-2">{{ $myProductCount }}</p>
        </div>

        {{-- Total Penjualan --}}
        <div class="p-6 bg-gradient-to-r from-green-500 to-green-600 text-white 
                    rounded-2xl shadow-lg hover:shadow-xl transition">
            <h2 class="text-lg font-semibold opacity-80">Total Penjualan</h2>
            <p class="text-5xl font-extrabold mt-2">{{ $mySales }}</p>
        </div>

        {{-- Akun --}}
        <div class="p-6 bg-gradient-to-r from-blue-500 to-blue-600 text-white 
                    rounded-2xl shadow-lg hover:shadow-xl transition">
            <h2 class="text-lg font-semibold opacity-80">Akun</h2>
            <p class="text-2xl font-bold mt-2">{{ auth()->user()->name }}</p>
        </div>

    </div>

    {{-- Tombol Navigasi --}}
    <div class="mb-10 flex gap-5">
        <a href="/seller/products"
            class="px-6 py-3 bg-gray-900 hover:bg-black text-white rounded-xl shadow transition">
            Kelola Produk
        </a>

        <a href="/seller/products/create"
            class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl shadow transition">
            Tambah Produk
        </a>
    </div>

    {{-- Produk Saya --}}
    <h2 class="text-3xl font-bold text-gray-900 mb-6">Produk Saya</h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-14">

        @foreach ($myProducts as $product)
            <div class="bg-white rounded-2xl p-4 shadow-lg hover:shadow-xl transition border border-gray-200">

                <img src="{{ asset('storage/' . $product->image) }}"
                     class="w-full h-52 object-cover rounded-xl mb-3"
                     onerror="this.src='/image/no-image.png'">

                <h3 class="text-xl font-bold text-gray-900">{{ $product->name }}</h3>

                <p class="text-green-700 font-semibold mt-1 text-lg">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </p>

                {{-- Tombol Detail (baru) --}}
                <a href="{{ route('seller.products.edit', $product->id) }}"
                class="block text-center mt-4 px-4 py-2 bg-yellow-500 hover:bg-yellow-600
                text-white rounded-lg shadow transition">
                Edit Produk
                </a>


            </div>
        @endforeach

    </div>

    {{-- Order Terbaru --}}
    <h2 class="text-3xl font-bold text-gray-900 mb-6">Order Terbaru</h2>

    @forelse ($recentOrders as $order)
        <div class="p-5 bg-white rounded-xl shadow-md border border-gray-200 mb-4">
            <p class="font-bold text-gray-900 text-lg">{{ $order->product->name }}</p>
            <p class="text-gray-700 mt-1">Pembeli: {{ $order->buyer->name }}</p>

            <p class="mt-2">
                Status:
                <span class="font-bold 
                    @if($order->status == 'pending') text-yellow-600
                    @elseif($order->status == 'accepted') text-green-600
                    @elseif($order->status == 'rejected') text-red-600
                    @else text-blue-600 @endif
                ">
                    {{ ucfirst($order->status) }}
                </span>
            </p>

            <a href="{{ route('seller.orders.show', $order->id) }}"
               class="mt-3 inline-block px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                Lihat Detail
            </a>

        </div>
    @empty
        <p class="text-gray-600">Belum ada order masuk.</p>
    @endforelse

</div>
@endsection
