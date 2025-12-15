@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-10 pt-40"> {{-- FIX: Dashboard turun ke bawah --}}
    
    <h1 class="text-4xl font-bold mb-10 text-gray-900">
        👤 Buyer Dashboard
    </h1>

    {{-- Solid Card, tanpa transparan --}}
    <div class="p-8 bg-white rounded-2xl shadow-xl border border-gray-200">
        <h2 class="text-xl font-semibold text-gray-800">Total Pesanan</h2>

        <p class="text-6xl font-extrabold text-gray-900 mt-4">
            {{ $orderCount ?? '0' }}
        </p>

        <p class="text-gray-600 mt-2">
            Terima kasih sudah berbelanja menggunakan platform kami 😊
        </p>
    </div>

    {{-- Tombol Navigasi --}}
    <div class="mt-12 flex flex-wrap gap-6">

        <a href="/products"
   class="px-8 py-4 bg-gray-900 text-white rounded-xl shadow-lg 
          hover:bg-black active:bg-gray-800 
          active:scale-95 active:shadow-md
          transition-all duration-150 ease-out">
    🛍 Lihat Katalog Produk
</a>


        <a href="{{ route('buyer.orders') }}"
           class="px-8 py-4 bg-blue-600 text-white rounded-xl shadow-lg 
                  hover:bg-blue-700 transition">
            📦 Riwayat Pesanan
        </a>

    </div>

</div>
@endsection
