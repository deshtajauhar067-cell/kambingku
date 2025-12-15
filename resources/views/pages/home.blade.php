@extends('layouts.app')
@section('title', 'Beranda')

@section('content')

{{-- ===== HERO SECTION ===== --}}
<section class="relative z-0 w-full min-h-screen flex items-center justify-center 
bg-cover bg-center overflow-hidden"
style="background-image: url('{{ asset('image/kambing.jpg') }}'); margin-top: -40px;">

    <div class="relative text-center text-white px-6">
        <h1 class="text-5xl md:text-6xl font-extrabold drop-shadow-lg">Kambing Berkualitas Premium</h1>

        <h2 class="text-4xl md:text-5xl font-bold mt-4 drop-shadow-lg">Untuk Qurban & Aqiqah</h2>

        <a href="{{ route('products.index') }}"
   class="inline-block mt-8 px-8 py-3 border border-white text-white text-lg font-semibold rounded-full 
   bg-transparent backdrop-blur-sm
   hover:bg-white hover:text-green-700 hover:shadow-xl transition-all duration-300">
   Lihat Katalog →
</a>

    </div>
</section>

<!-- Animasi sederhana -->
<style>
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(15px); }
  to { opacity: 1; transform: translateY(0); }
}
.animate-fadeIn {
  animation: fadeIn 1.2s ease-out;
}
</style>


{{-- ===== KATALOG SECTION ===== --}}
<section class="py-20 bg-white">
  <div class="container mx-auto px-6 grid md:grid-cols-4 gap-8">

    {{-- Filter Sidebar --}}
    <aside class="md:col-span-1 bg-gray-50 p-6 rounded-lg shadow-sm border border-gray-200">
      <h3 class="text-lg font-semibold text-gray-800 mb-4">Filter</h3>

      <div class="mb-5">
        <h4 class="text-sm font-bold text-gray-700 mb-2">Jenis Kambing</h4>
        <ul class="space-y-2 text-sm text-gray-700">
          <li><input type="checkbox" checked> Kambing Jawa</li>
          <li><input type="checkbox"> Kambing Kacang</li>
          <li><input type="checkbox"> Kambing Gibas</li>
        </ul>
      </div>

      <div class="mb-5">
        <h4 class="text-sm font-bold text-gray-700 mb-2">Berat</h4>
        <ul class="space-y-2 text-sm text-gray-700">
          <li><input type="checkbox"> &lt; 20 Kg</li>
          <li><input type="checkbox"> 20 - 30 Kg</li>
          <li><input type="checkbox" checked> 30 - 40 Kg</li>
        </ul>
      </div>

      <div>
        <h4 class="text-sm font-bold text-gray-700 mb-2">Status</h4>
        <ul class="space-y-2 text-sm text-gray-700">
          <li><input type="checkbox" checked> Tersedia</li>
          <li><input type="checkbox"> Dipesan</li>
        </ul>
      </div>
    </aside>

    {{-- Grid Produk --}}
    <div class="md:col-span-3">
      <h2 class="text-2xl font-bold text-green-800 mb-6">Katalog Kambing</h2>
      <p class="text-gray-600 mb-10">Pilih kambing sesuai kebutuhan anda</p>

      {{-- 2-3 Kolom Produk --}}
      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
        
        @foreach (range(1,6) as $i)
        @php
            // Loop gambar kambing1–kambing5
            $imgIndex = ($i % 5) + 1;
        @endphp

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-lg transition">
          <img src="{{ asset('image/kambing' . $imgIndex . '.jpg') }}" 
               alt="Kambing {{ $i }}" 
               class="rounded-t-lg w-full h-48 object-cover">

          <div class="p-4">
            <h3 class="text-lg font-semibold text-gray-800">Kambing {{ $i }}</h3>
            <p class="text-sm text-gray-500 mt-1">Berat: 35 Kg</p>
            <p class="text-green-700 font-bold mt-2">
              Rp {{ number_format(4500000 + $i * 100000, 0, ',', '.') }}
            </p>

            <div class="flex justify-between items-center mt-4">
              <a href="{{ route('products.index') }}" 
   class="bg-green-700 text-white px-3 py-2 rounded hover:bg-green-800 text-sm transition">
   Lihat Produk
              </a>
              
              <a href="{{ route('products.index') }}" 
   class="border border-green-700 text-green-700 px-3 py-2 rounded hover:bg-green-700 hover:text-white text-sm transition">
   Beli Sekarang
              </a>
            </div>
          </div>
        </div>

        @endforeach
        
      </div>
    </div>
  </div>
</section>

<section class="py-20 bg-white">
    <div class="max-w-6xl mx-auto text-center px-6">

        <h2 class="text-3xl font-bold text-gray-800 mb-6">
            Mengapa Memilih <span class="text-green-700">Kambing Kami?</span>
        </h2>

        <p class="text-gray-600 mb-14 max-w-2xl mx-auto">
            Kami memastikan setiap kambing yang kami jual terjaga kualitasnya,
            sehat, dan sesuai standar kurban & konsumsi.
        </p>

        <div class="grid md:grid-cols-3 gap-10">

            <!-- Card -->
            <div class="p-8 bg-gray-50 rounded-2xl shadow hover:shadow-lg transition">
                <div class="text-green-600 text-5xl mb-5">🐐</div>
                <h3 class="text-xl font-semibold mb-2">Kambing Sehat & Berkualitas</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Kambing dirawat dengan baik, pakan alami, dan rutin diperiksa dokter hewan.
                </p>
            </div>

            <div class="p-8 bg-gray-50 rounded-2xl shadow hover:shadow-lg transition">
                <div class="text-green-600 text-5xl mb-5">💰</div>
                <h3 class="text-xl font-semibold mb-2">Harga Jujur & Transparan</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Harga sesuai kondisi kambing tanpa biaya tersembunyi.
                </p>
            </div>

            <div class="p-8 bg-gray-50 rounded-2xl shadow hover:shadow-lg transition">
                <div class="text-green-600 text-5xl mb-5">🚚</div>
                <h3 class="text-xl font-semibold mb-2">Pengiriman Aman & Cepat</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Proses pengiriman cepat dengan standar keamanan terbaik.
                </p>
            </div>

        </div>
    </div>
</section>

<section class="py-20 bg-gray-50">
    <div class="max-w-5xl mx-auto text-center px-6">

        <h2 class="text-3xl font-bold text-gray-800 mb-6">
            Apa Kata <span class="text-green-700">Pelanggan Kami?</span>
        </h2>

        <p class="text-gray-600 mb-14">
            Ulasan asli dari pelanggan yang telah membeli langsung.
        </p>

        <div class="grid md:grid-cols-3 gap-10">

            <!-- 1 -->
            <div class="bg-white p-8 rounded-2xl shadow hover:shadow-xl transition">
                <p class="text-gray-700 italic mb-5">
                    "Kambingnya sehat dan besar. Pelayanan ramah dan pengiriman cepat!"
                </p>
                <h3 class="font-semibold text-green-700">— Budi Santoso</h3>
            </div>

            <!-- 2 -->
            <div class="bg-white p-8 rounded-2xl shadow hover:shadow-xl transition">
                <p class="text-gray-700 italic mb-5">
                    "Harga sesuai kualitas. Cocok banget buat kurban keluarga kami."
                </p>
                <h3 class="font-semibold text-green-700">— Rina Andini</h3>
            </div>

            <!-- 3 -->
            <div class="bg-white p-8 rounded-2xl shadow hover:shadow-xl transition">
                <p class="text-gray-700 italic mb-5">
                    "Terpercaya! Sudah beli 2 kali untuk aqiqah, selalu memuaskan."
                </p>
                <h3 class="font-semibold text-green-700">— Alfin Hakim</h3>
            </div>

        </div>
    </div>
</section>

<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-6 md:px-12 lg:px-20">
        <h2 class="text-4xl font-bold text-center mb-8">Tentang Kami</h2>

        <div class="grid md:grid-cols-2 gap-10 items-center">
            <div>
                <h3 class="text-2xl font-semibold mb-4">Siapa Kami?</h3>
                <p class="text-gray-700 leading-relaxed mb-4">
                    Kami adalah platform profesional yang menyediakan layanan terbaik dalam manajemen kambing, 
                    katalog produk, dan layanan peternakan modern. Sistem kami dibuat untuk membantu 
                    pengguna menemukan produk berkualitas dengan mudah.
                </p>

                <p class="text-gray-700 leading-relaxed">
                    Dengan pengalaman dan dedikasi tinggi, kami terus mengembangkan fitur agar dapat 
                    memudahkan pelanggan dalam mengelola kebutuhan peternakan dengan efisien, aman, 
                    dan nyaman.
                </p>
            </div>

            <div class="rounded-xl overflow-hidden shadow-lg">
                <img src="/image/home1.jpg" alt="Tentang Kami" class="w-full object-cover">
            </div>
        </div>
    </div>
</section>

<section class="py-20 bg-white">
    <div class="container mx-auto px-6 md:px-12 lg:px-20">
        <h2 class="text-4xl font-bold text-center mb-12">Pertanyaan Umum (FAQ)</h2>

        <div class="space-y-4">
            @php
                $faq = [
                    ["Apa itu platform ini?", "Platform ini adalah sistem katalog kambing yang memudahkan Anda melihat produk dan detailnya secara lengkap."],
                    ["Bagaimana cara melihat detail produk?", "Klik pada tombol 'Detail' pada setiap kartu produk, Anda akan dibawa ke halaman khusus produk tersebut."],
                    ["Apakah data produk selalu update?", "Ya, data produk langsung terhubung dengan database sehingga selalu diperbarui secara real-time."],
                    ["Bisakah saya menambahkan produk sendiri?", "Jika Anda Admin, Anda memiliki akses untuk menambah, mengedit, dan menghapus produk."]
                ];
            @endphp

            @foreach($faq as $item)
            <div class="border rounded-lg p-4">
                <button onclick="this.nextElementSibling.classList.toggle('hidden')" 
                        class="w-full text-left text-lg font-medium flex justify-between items-center">
                    {{ $item[0] }}
                    <span>+</span>
                </button>
                <div class="mt-2 text-gray-600 hidden">
                    {{ $item[1] }}
                </div>
            </div>
            @endforeach

        </div>
    </div>
</section>

@endsection
