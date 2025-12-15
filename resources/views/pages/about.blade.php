@extends('layouts.app')
@section('title', 'Tentang Kami')

@section('content')
<section class="bg-white py-20">
  <div class="container mx-auto px-6 max-w-5xl text-gray-700 leading-relaxed">

    {{-- Header --}}
    <div class="text-center mb-12">
      <h1 class="text-4xl font-bold text-green-800 mb-4">Tentang KambingKu</h1>
      <p class="text-gray-600 max-w-2xl mx-auto">
        Cakra Sabana adalah platform jual beli kambing terpercaya yang menghubungkan peternak lokal 
        dengan pembeli di seluruh Indonesia. Kami menjamin kualitas, transparansi, dan kemudahan transaksi.
      </p>
    </div>

    {{-- Section 1 --}}
    <div class="grid md:grid-cols-2 gap-10 items-center mb-16">
      <img src="{{ asset('image/about6.jpg') }}" alt="Peternakan Kambing" class="rounded-xl shadow-lg">
      <div>
        <h2 class="text-2xl font-semibold text-green-700 mb-3">Pengalaman dari Peternak Lokal</h2>
        <p>
          Kami bekerja sama dengan peternak yang telah berpengalaman puluhan tahun dalam 
          membudidayakan kambing unggulan. Semua hewan kami dirawat dengan standar kesehatan tinggi.
        </p>
      </div>
    </div>

    {{-- Section 2 --}}
    <div class="grid md:grid-cols-2 gap-10 items-center">
      <div>
        <h2 class="text-2xl font-semibold text-green-700 mb-3">Mengapa Memilih KambingKu?</h2>
        <ul class="list-disc pl-6 space-y-2">
          <li>Transaksi aman dan cepat</li>
          <li>Harga kompetitif langsung dari peternak</li>
          <li>Kambing dijamin sehat dan berkualitas</li>
          <li>Pengiriman ke seluruh Indonesia</li>
        </ul>
      </div>
      <img src="{{ asset('image/about1.jpg') }}" alt="Kambing Berkualitas" class="rounded-xl shadow-lg">
    </div>

  </div>
</section>

{{-- Section 3 --}}
    <div class="grid md:grid-cols-2 gap-10 items-center mb-16">
      <img src="{{ asset('image/about3.jpg') }}" alt="Peternakan Kambing" class="rounded-xl shadow-lg">
      <div>
        <h2 class="text-2xl font-semibold text-green-700 mb-3">Pengalaman dari Peternak Lokal</h2>
        <p>
          Kami bekerja sama dengan peternak yang telah berpengalaman puluhan tahun dalam 
          membudidayakan kambing unggulan. Semua hewan kami dirawat dengan standar kesehatan tinggi.
        </p>
      </div>
    </div>

 {{-- Section 4 --}}
    <div class="grid md:grid-cols-2 gap-10 items-center">
      <div>
        <h2 class="text-2xl font-semibold text-green-700 mb-3">Mengapa Memilih KambingKu?</h2>
        <ul class="list-disc pl-6 space-y-2">
          <li>Transaksi aman dan cepat</li>
          <li>Harga kompetitif langsung dari peternak</li>
          <li>Kambing dijamin sehat dan berkualitas</li>
          <li>Pengiriman ke seluruh Indonesia</li>
        </ul>
      </div>
      <img src="{{ asset('image/about4.jpg') }}" alt="Kambing Berkualitas" class="rounded-xl shadow-lg">
    </div>

  </div>
</section>

{{-- Section 5 --}}
    <div class="grid md:grid-cols-2 gap-10 items-center mb-16">
      <img src="{{ asset('image/about2.jpg') }}" alt="Peternakan Kambing" class="rounded-xl shadow-lg">
      <div>
        <h2 class="text-2xl font-semibold text-green-700 mb-3">Pengalaman dari Peternak Lokal</h2>
        <p>
          Kami bekerja sama dengan peternak yang telah berpengalaman puluhan tahun dalam 
          membudidayakan kambing unggulan. Semua hewan kami dirawat dengan standar kesehatan tinggi.
        </p>
      </div>
    </div>
@endsection
