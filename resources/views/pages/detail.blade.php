@extends('layouts.app')
@section('title', 'Detail Produk')

@section('content')
<section class="py-20 bg-gray-50">
  <div class="container mx-auto px-6 grid md:grid-cols-2 gap-10">

    <div>
      <img src="{{ asset('storage/products/' . $product->image) }}" 
           alt="{{ $product->name }}" 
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

      <div class="flex gap-4">
    <a href="{{ route('buyer.checkout.form', $product->id) }}"
   class="px-5 py-2 bg-green-600 text-white rounded-lg shadow hover:bg-green-700">
    Beli Sekaran
</a>


        <a href="{{ route('products.index') }}"
           class="border px-6 py-3 rounded-lg text-gray-600 hover:bg-gray-100">
          Kembali
        </a>
      </div>
    </div>

  </div>
</section>
@endsection
