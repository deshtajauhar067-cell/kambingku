@extends('layouts.app')

@section('title', 'Produk Saya')

@section('content')
<div class="container mx-auto py-10">

    <div class="flex justify-between items-center mb-8">
        <h2 class="text-3xl font-bold text-gray-800">Produk Saya</h2>

        <a href="{{ route('seller.products.create') }}"
           class="bg-blue-600 text-white px-5 py-2.5 rounded-lg shadow hover:bg-blue-700 transition">
            + Tambah Produk
        </a>
    </div>

    <div class="bg-white shadow-lg rounded-xl p-6">
        <table class="w-full border rounded-lg overflow-hidden">

            <thead>
                <tr class="bg-gray-100 border-b text-gray-700">
                    <th class="p-3 text-left">Gambar</th>
                    <th class="p-3 text-left">Nama</th>
                    <th class="p-3 text-left">Harga</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($products as $product)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3">
                        <img src="{{ asset('storage/'.$product->image) }}"
                             class="w-20 h-20 rounded-lg object-cover shadow">
                    </td>

                    <td class="p-3 text-gray-800 font-medium">{{ $product->name }}</td>

                    <td class="p-3 text-gray-700">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </td>

                    <td class="p-3">
                        <div class="flex justify-center gap-2">

                            {{-- EDIT --}}
                            <a href="{{ route('seller.products.edit', $product->id) }}"
                               class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition">
                                Edit
                            </a>

                            {{-- HAPUS --}}
                            <form action="{{ route('seller.products.destroy', $product->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                @csrf @method('DELETE')

                                <button
                                  class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="4" class="text-center p-4 text-gray-500">
                        Belum ada produk.
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>
@endsection
