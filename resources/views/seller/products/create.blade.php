@extends('layouts.app')

@section('content')
<div class="container mx-auto py-10 w-full md:w-1/2">

    <div class="bg-white shadow-xl rounded-xl p-8">

        <h2 class="text-3xl font-bold mb-6 text-gray-800">Tambah Produk Baru</h2>

        <form action="{{ route('seller.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <label class="font-semibold">Nama Produk</label>
            <input type="text" name="name" class="w-full border p-2 rounded mb-4">

            <label class="font-semibold">Harga</label>
            <input type="number" name="price" class="w-full border p-2 rounded mb-4">

            <label class="font-semibold">Berat</label>
            <input type="text" name="weight" class="w-full border p-2 rounded mb-4">

            <label class="font-semibold">Gambar</label>
            <input type="file" name="image" class="w-full border p-2 rounded mb-4">

            <label class="font-semibold">Deskripsi</label>
            <textarea name="description" class="w-full border p-2 rounded mb-4"></textarea>

            <label>Stok</label>
<input type="number" name="stock"
       class="w-full border p-2 mb-3"
       placeholder="Jumlah stok">

            <button class="bg-green-600 text-white px-5 py-2.5 rounded-lg shadow hover:bg-green-700 transition">
                Simpan
            </button>
        </form>

    </div>

</div>
@endsection
