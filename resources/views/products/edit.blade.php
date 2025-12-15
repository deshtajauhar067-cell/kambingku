@extends('layouts.app')

@section('content')
<div class="container py-10 w-1/2">

    <h2 class="text-2xl font-bold mb-5">Edit Produk: {{ $product->name }}</h2>

    @php
        $role = auth()->user()->role; // admin atau seller
    @endphp

    <form action="{{ route($role . '.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Nama</label>
        <input type="text" name="name" class="w-full border p-2 mb-3"
               value="{{ old('name', $product->name) }}">

        <label>Harga</label>
        <input type="number" name="price" class="w-full border p-2 mb-3"
               value="{{ old('price', $product->price) }}">

        <label>Berat</label>
        <input type="text" name="weight" class="w-full border p-2 mb-3"
               value="{{ old('weight', $product->weight) }}">

        <div class="mb-3">
            <p>Gambar Saat Ini:</p>
            <img src="{{ asset('storage/' . $product->image) }}"
                 class="w-32 h-32 object-cover border rounded shadow mt-1">
        </div>

        <label>Ganti Gambar</label>
        <input type="file" name="image" class="w-full border p-2 mb-3">
        <small class="text-gray-500 block mb-3">Kosongkan jika tidak ingin mengganti gambar.</small>

        <label>Deskripsi</label>
        <textarea name="description" class="w-full border p-2 mb-5">{{ old('description', $product->description) }}</textarea>

        <label class="font-semibold">Stok</label>
        <input type="number" name="stock"
        value="{{ $product->stock }}"
        class="w-full border p-2 rounded mb-4" min="0">
        <div class="flex gap-4">
             <button type="submit" class="bg-yellow-600 text-white px-4 py-2 rounded">Perbarui Produk</button>
             <a href="{{ route($role . '.products.index') }}" class="px-4 py-2 bg-gray-400 text-white rounded">Batal</a>
        </div>
    </form>
</div>
@endsection
