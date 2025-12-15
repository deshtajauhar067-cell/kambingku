@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10">

    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold">Daftar Produk</h1>

        {{-- Tombol Tambah Produk hanya untuk admin atau seller --}}
        @if(auth()->check() && (auth()->user()->role === 'admin' || auth()->user()->role === 'seller'))
            {{-- 📌 A. Tambah Produk (versi modern) --}}
            <a href="{{ route(auth()->user()->role . '.products.create') }}" 
               class="bg-green-600 text-white px-5 py-2 rounded-lg shadow-md hover:bg-green-700 hover:shadow-lg transition-all">
               + Tambah Produk</a>
        @endif

    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8 mt-8">
        @forelse ($products as $p)
        <div class="border rounded-xl shadow bg-white overflow-hidden">

            <img src="{{ asset('storage/' . $p->image) }}" 
                 class="w-full h-48 object-cover"
                 alt="{{ $p->name }}">

            <div class="p-4">
                <h3 class="font-bold text-lg">{{ $p->name }}</h3>

                <p class="text-green-700 font-bold mt-1">
                    Rp {{ number_format($p->price, 0, ',', '.') }}
                </p>

                {{-- **BLOK AKSI YANG BENAR DAN LENGKAP** --}}
                <div class="mt-4 flex gap-2">

                    {{-- Buyer bisa beli --}}
                    @auth
                        @if(auth()->user()->role === 'buyer')
                            {{-- ROUTE DIPASTIKAN MENGGUNAKAN 'buyer.checkout.process' --}}
                            <form action="{{ route('buyer.checkout.process', $p->id) }}" method="POST">
                                @csrf
                                {{-- 📌 B. Tombol Beli Sekarang (versi modern) --}}
                                <button type="submit" 
                                        class="px-4 py-2 bg-green-600 text-white rounded-lg shadow-md hover:bg-green-700 hover:shadow-lg transition-all">
                                    Beli Sekarang</button>
                            </form>
                        @endif
                    @endauth

                    {{-- Semua user boleh lihat detail --}}
                    {{-- 📌 C. Tombol Detail (versi premium) --}}
                    <a href="{{ route('products.show', $p->id) }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow-md hover:bg-blue-700 hover:shadow-lg transition-all">
                        Detail</a>


                    {{-- EDIT & HAPUS — HANYA ADMIN --}}
                    @if(auth()->check() && auth()->user()->role === 'admin')
                        
                        {{-- 📌 D. Tombol Edit (versi modern) --}}
                        <a href="{{ route('admin.products.edit', $p->id) }}"
                           class="px-4 py-2 bg-yellow-500 text-white rounded-lg shadow-md hover:bg-yellow-600 hover:shadow-lg transition-all">
                           Edit</a>

                        <form action="{{ route('admin.products.destroy', $p->id) }}" 
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus produk?')">
                            @csrf
                            @method('DELETE')

                            {{-- 📌 E. Tombol Hapus (versi modern) --}}
                            <button type="submit"
                               class="px-4 py-2 bg-red-600 text-white rounded-lg shadow-md hover:bg-red-700 hover:shadow-lg transition-all">
                               Hapus</button>
                        </form>

                    @endif
                </div>

            </div>
        </div>
        @empty
        <p class="text-gray-500 col-span-4 text-center">Belum ada produk ditambahkan.</p>
        @endforelse
    </div>

</div>
@endsection