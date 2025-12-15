@extends('layouts.app')
@section('title', 'Detail Produk')

@section('content')
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-6 grid md:grid-cols-2 gap-10">

        <div>
            <img src="{{ asset('storage/' . $product->image) }}"
            onerror="this.src='/image/no-image.png'"
            class="rounded-xl shadow-lg w-full">

        </div>

        <div>
            <h1 class="text-3xl font-bold text-green-800 mb-3">{{ $product->name }}</h1>
            <p class="text-gray-600 mb-4">{{ $product->description }}</p>

            <div class="mb-3">
                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                    Berat: {{ $product->weight }} Kg
                </span>
            </div>

            <p class="text-2xl font-bold text-green-700 mb-6">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </p>

           {{-- STATUS STOK --}}
<div class="mb-4">
    <span class="px-3 py-1 rounded-full text-sm
    {{ $product->stock > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
        {{ $product->stock > 0 ? 'Stok Tersedia' : 'Stok Habis' }}
    </span>
</div>

<div class="flex gap-4 flex-wrap">

@auth
@if(auth()->user()->role === 'buyer')

    {{-- 🛒 TOMBOL BELI --}}
    @if($product->stock > 0)
        <a href="{{ route('buyer.checkout.form', $product->id) }}"
           class="px-5 py-3 bg-green-600 text-white rounded-lg shadow-md hover:bg-green-700 transition">
           Beli Sekarang
        </a>
    @else
        <button disabled
           class="px-5 py-3 bg-gray-400 text-white rounded-lg cursor-not-allowed opacity-70">
           Stok Habis
        </button>
    @endif

    {{-- 💬 WHATSAPP --}}
    @if($product->stock > 0)
        <a href="https://wa.me/{{ $product->seller->whatsapp_number }}?text=Halo, saya tertarik dengan produk {{ $product->name }}"
           target="_blank"
           class="flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white px-5 py-3 rounded-full shadow">
            WhatsApp Seller
        </a>
    @else
        <button disabled
           class="flex items-center gap-2 bg-gray-400 text-white px-5 py-3 rounded-full cursor-not-allowed opacity-70">
           WhatsApp Tidak Tersedia
        </button>
    @endif

@endif
@endauth

{{-- 🔙 KEMBALI --}}
<a href="{{ route('products.index') }}"
   class="px-6 py-3 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400">
   Kembali
</a>

{{-- ✏️ EDIT (ADMIN) --}}
@if(auth()->check() && auth()->user()->role === 'admin')
    <a href="{{ route('admin.products.edit', $product->id) }}"
       class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">
       Edit
    </a>
@endif

</div>

        </div>

    </div>
</section>
@endsection