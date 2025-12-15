@extends('layouts.app')

@section('content')
<div class="container py-10 w-1/2">

    <h2 class="text-2xl font-bold mb-5">Tambah Produk</h2>

    @php
        $role = auth()->user()->role; // admin atau seller
    @endphp

    <form action="{{ route($role . '.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Nama</label>
        <input type="text" name="name" class="w-full border p-2 mb-3">

        <label>Harga</label>
        <input type="number" name="price" class="w-full border p-2 mb-3">

        <label>Berat</label>
        <input type="text" name="weight" class="w-full border p-2 mb-3">

        <label>Gambar</label>
        <input type="file" name="image" class="w-full border p-2 mb-3">

        <label>Deskripsi</label>
        <textarea name="description" class="w-full border p-2 mb-3"></textarea>

        <label class="font-semibold">Stok</label>
        <input type="number" name="stock"
        class="w-full border p-2 rounded mb-4"
         min="0" placeholder="Jumlah stok">

        <button class="bg-green-600 text-white px-4 py-2 rounded">Simpan</button>
    </form>
</div>
@endsection
