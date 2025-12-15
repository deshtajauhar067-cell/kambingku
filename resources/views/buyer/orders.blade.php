@extends('layouts.app')
@section('title', 'Pesanan Saya')

@section('content')

{{-- 🔔 ALERT SUKSES --}}
@if(session('success'))
<div 
  x-data="{ show: true }"
  x-show="show"
  x-init="setTimeout(() => show = false, 4000)"
  class="mb-6 p-4 rounded-lg bg-green-100 text-green-700 shadow">
    {{ session('success') }}
</div>
@endif

<div class="max-w-4xl mx-auto mt-32 p-6 bg-white shadow-xl rounded-xl">

    <h2 class="text-3xl font-bold mb-6 text-green-800">📦 Pesanan Saya</h2>

    @forelse ($orders as $order)
        <div class="p-5 mb-4 border rounded-lg bg-gray-50 shadow-sm hover:shadow transition">

            <h3 class="text-xl font-bold text-gray-800">
                {{ $order->product->name ?? '-' }}
            </h3>

            <p class="text-gray-600">
                Penjual:
                <b>{{ $order->product->seller->name ?? '-' }}</b>
            </p>

            <p class="text-gray-600">Jumlah: <b>{{ $order->qty }}</b></p>

            <p class="text-gray-700">
                Total Harga:
                <span class="font-bold text-green-700">
                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                </span>
            </p>

            <p class="text-gray-600 mt-1">
            Metode Pembayaran:
           <b class="uppercase text-gray-800">
           {{ $order->payment_method }}
           </b>
        </p>

        {{-- 🧾 BUKTI TRANSFER --}}
        @if($order->payment_method === 'transfer' && $order->payment_proof)
        <div class="mt-3">
        <p class="text-sm font-semibold text-gray-700">Bukti Pembayaran:</p>
        <img src="{{ asset('storage/'.$order->payment_proof) }}"
             class="w-40 rounded shadow border mt-1">
        </div>
        @endif

            @php
                $badge = [
                    'pending' => 'bg-yellow-100 text-yellow-700',
                    'paid' => 'bg-blue-100 text-blue-700',
                    'success' => 'bg-green-100 text-green-700',
                    'canceled' => 'bg-red-100 text-red-700'
                ];
            @endphp

            <span class="px-3 py-1 rounded-full text-sm font-bold 
                {{ $badge[$order->status] ?? 'bg-gray-200 text-gray-700' }}">
                {{ ucfirst($order->status) }}
            </span>

        </div>
    @empty
        <p class="text-gray-500 text-center py-6">Belum ada pesanan.</p>
    @endforelse

</div>
@endsection
