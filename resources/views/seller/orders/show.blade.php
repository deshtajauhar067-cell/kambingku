    @extends('layouts.app')

    @section('title', 'Detail Order')

    @section('content')
    <div class="container mx-auto mt-32 p-6 bg-white shadow rounded">

        <h2 class="text-2xl font-bold mb-4 text-green-700">Detail Order</h2>

        {{-- INFO PRODUK --}}
        <div class="mb-6">
            {{-- 💳 INFO PEMBAYARAN --}}
        @if($order->payment_method === 'transfer' && $order->payment_proof)
        <div class="mb-6">
        <h3 class="text-xl font-semibold mb-2">Bukti Pembayaran</h3>
        <img src="{{ asset('storage/'.$order->payment_proof) }}"
             class="w-64 rounded shadow border">
       </div>
       @endif

       {{-- 📄 DOWNLOAD INVOICE --}}
<div class="mb-6">
    <a href="{{ route('seller.invoice.download', $order->id) }}"
       class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        Download Invoice (PDF)
    </a>
</div>

            <h3 class="text-xl font-semibold mb-2">Produk</h3>
            <p><b>Nama Produk:</b> {{ $order->product->name }}</p>
            <p><b>Harga:</b> Rp {{ number_format($order->product->price, 0, ',', '.') }}</p>
            <p><b>Jumlah:</b> {{ $order->qty }}</p>
            <p><b>Total Harga:</b> 
                <span class="font-bold text-green-700">
                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                </span>
            </p>
        </div>

        {{-- INFO PEMBELI --}}
        <div class="mb-6">
            <h3 class="text-xl font-semibold mb-2">Data Pembeli</h3>
            <p><b>Nama:</b> {{ $order->shipping_name }}</p>
            <p><b>Nomor HP:</b> {{ $order->shipping_phone }}</p>
            <p><b>Alamat Lengkap:</b><br>
                {{ $order->shipping_address }},
                {{ $order->shipping_city }},
                {{ $order->shipping_province }},
                {{ $order->shipping_postal_code }}
            </p>
        </div>

        {{-- STATUS --}}
        <div class="mb-6">
            <h3 class="text-xl font-semibold mb-2">Status Pesanan</h3>
            <form action="{{ route('seller.orders.update', $order->id) }}" method="POST">
                @csrf
                @method('PUT')

                <select name="status" class="border px-3 py-2 rounded mb-2">
                    <option value="pending"   {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="accepted"  {{ $order->status == 'accepted' ? 'selected' : '' }}>Diterima</option>
                    <option value="rejected"  {{ $order->status == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                </select>

                <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    Update Status
                </button>
            </form>
        </div>

        {{-- CHAT WA --}}
        <div class="mt-6">
            <a 
                href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->shipping_phone) }}?text=Halo%20{{ urlencode($order->shipping_name) }},%20saya%20seller%20terkait%20pesanan%20produk%20{{ urlencode($order->product->name) }}"
                target="_blank"
                class="bg-green-500 text-white px-5 py-3 rounded-lg hover:bg-green-600"
            >
                Chat Pembeli via WhatsApp
            </a>
        </div>

        <div class="mt-6">
            <a href="{{ route('seller.orders.index') }}" class="text-blue-600 hover:underline">
                ← Kembali ke daftar order
            </a>
        </div>
    </div>
    @endsection
