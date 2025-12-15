@extends('layouts.app')
@section('title', 'Kontak Kami')

@section('content')
<section class="bg-gray-50 py-20">
    <div class="container mx-auto px-6 max-w-4xl">
        
        {{-- Header --}}
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-green-800 mb-3">Hubungi Kami</h1>
            <p class="text-gray-600">Punya pertanyaan atau ingin pesan kambing? Silakan kirim pesan melalui form di bawah.</p>
        </div>

        {{-- Grid --}}
        <div class="grid md:grid-cols-2 gap-10 items-start">
            {{-- Form Kontak --}}
            <div class="bg-white p-6 rounded-lg shadow border border-gray-200">
                <h2 class="text-xl font-semibold text-green-700 mb-4">Kirim Pesan</h2>
                
                {{-- START: Success Message (Kode Baru) --}}
                @if(session('success'))
                  <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                      {{ session('success') }}
                  </div>
                @endif
                {{-- END: Success Message --}}

                <form action="{{ route('contact.send') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                        <input type="text" name="name" class="w-full border rounded px-3 py-2 mt-1">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" class="w-full border rounded px-3 py-2 mt-1">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Pesan</label>
                        <textarea name="message" rows="4" class="w-full border rounded px-3 py-2 mt-1"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-green-700 text-white py-3 rounded-lg hover:bg-green-800 transition">
                        Kirim Pesan
                    </button>
                </form>
            </div>

            {{-- Info Kontak --}}
            <div class="space-y-6 text-gray-700">
                <div>
                    <h2 class="text-xl font-semibold text-green-700 mb-2">Alamat</h2>
                    <p>Jl.Godeg No. 123<br>Krembung, Jawa Timur, Indonesia</p>
                </div>
                <div>
                    <h2 class="text-xl font-semibold text-green-700 mb-2">Kontak</h2>
                    <p>Telepon: <a href="tel:+628123456789" class="text-green-700">+62 895 1576 7580</a></p>
                    <p>Email: <a href="mailto:info@kambingku.com" class="text-green-700">info@CakraSabana.com</a></p>
                </div>
                <div>
                    <h2 class="text-xl font-semibold text-green-700 mb-2">Jam Operasional</h2>
                    <p>Senin - Sabtu: 08.00 - 17.00<br>Minggu: Tutup</p>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection