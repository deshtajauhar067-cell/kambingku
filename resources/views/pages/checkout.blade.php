@extends('layouts.app')
@section('title','Checkout')

@section('content')
<div class="container mx-auto py-12 max-w-3xl">
  <h2 class="text-2xl font-bold mb-6">Checkout — {{ $product->name }}</h2>

  <div class="bg-white rounded-lg shadow p-6 mb-6 grid md:grid-cols-2 gap-6">
    <div>
      <img src="{{ asset('storage/products/' . $product->image) }}" class="w-full h-56 object-cover rounded">
      <p class="mt-3 text-gray-600">{{ $product->description }}</p>
    </div>

    <div>
      <p class="text-lg font-semibold">{{ $product->name }}</p>
      <p class="text-green-700 font-bold text-2xl mb-4">Rp {{ number_format($product->price,0,',','.') }}</p>

      <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">

        <label class="block text-sm font-medium">Jumlah</label>
        <input type="number" name="qty" value="1" min="1" class="w-24 border rounded p-2 mb-3">

        <label class="block text-sm font-medium">Nama Penerima</label>
        <input type="text" name="customer_name" value="{{ old('customer_name', auth()->user()->name ?? '') }}" class="w-full border rounded p-2 mb-3" required>

        <label class="block text-sm font-medium">Telepon</label>
        <input type="text" name="phone" value="{{ old('phone') }}" class="w-full border rounded p-2 mb-3" required>

        <label class="block text-sm font-medium">Alamat Pengiriman</label>
        <textarea name="address" class="w-full border rounded p-2 mb-4" rows="4" required>{{ old('address') }}</textarea>

        <div class="flex gap-3">
          <button type="submit" class="bg-green-700 text-white px-4 py-2 rounded">Konfirmasi & Checkout</button>
          <a href="{{ route('products.show', $product->id) }}" class="px-4 py-2 border rounded text-gray-600">Kembali</a>
        </div>
      </form>
    </div>
  </div>

</div>
@endsection
