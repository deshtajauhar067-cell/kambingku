@extends('layouts.app')
@section('title','Produk')

@section('content')
<section class="py-16 container mx-auto mt-32">
  <h2 class="text-3xl font-bold text-green-700 mb-8 text-center">Daftar Kambing Tersedia</h2>

  <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8 px-4">
    @foreach ($products as $product)
    <div class="bg-white rounded-lg shadow hover:shadow-lg transition">
      
      <img src="{{ asset('storage/' . $product->image) }}"
     class="rounded-t-lg w-full h-48 object-cover">

      <div class="p-4">
        <h3 class="text-lg font-semibold text-gray-800">{{ $product->name }}</h3>
        <p class="text-green-600 font-bold mt-1">
            Rp {{ number_format($product->price, 0, ',', '.') }}
        </p>

        <div class="mt-3 flex gap-2">
          <a href="{{ route('products.show', $product->id) }}"
             class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 w-full text-center">
            Detail
          </a>

        <form action="{{ route('checkout', $product->id) }}" method="POST" class="w-full">
    @csrf
    <button class="bg-green-600 text-white px-4 py-2 rounded w-full hover:bg-green-700">
        Beli Sekarang
    </button>
</form>

        </div>

      </div>

    </div>
    @endforeach
  </div>
</section>
@endsection
