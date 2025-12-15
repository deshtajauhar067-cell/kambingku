@extends('layouts.app')

@section('content')
<div class="container mx-auto py-10 w-full md:w-1/2">

    <div class="bg-white shadow-xl rounded-xl p-8">

        <h2 class="text-3xl font-bold mb-6 text-gray-800">Edit Produk</h2>

        <form action="{{ route('seller.products.update', $product->id) }}"
              method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <label class="font-semibold">Nama</label>
            <input type="text" name="name" value="{{ $product->name }}"
                   class="w-full border p-2 rounded mb-4">

            <label class="font-semibold">Harga</label>
            <input type="number" name="price" value="{{ $product->price }}"
                   class="w-full border p-2 rounded mb-4">

            <label class="font-semibold">Berat</label>
            <input type="text" name="weight" value="{{ $product->weight }}"
                   class="w-full border p-2 rounded mb-4">

            <label class="font-semibold">Gambar Baru</label>
            <input type="file" name="image"
                   class="w-full border p-2 rounded mb-4">

            <img src="{{ asset('storage/'.$product->image) }}"
                 class="w-32 rounded-lg shadow mb-4">

            <label class="font-semibold">Deskripsi</label>

            <label>Stok</label>
<input type="number" name="stock"
       value="{{ $product->stock }}"
       class="w-full border p-2 mb-3">

            <textarea name="description"
                       class="w-full border p-2 rounded mb-4">{{ $product->description }}</textarea>

            <button class="bg-blue-600 text-white px-5 py-2.5 rounded-lg shadow hover:bg-blue-700 transition">
                Update
            </button>

        </form>

    </div>

</div>
@endsection
