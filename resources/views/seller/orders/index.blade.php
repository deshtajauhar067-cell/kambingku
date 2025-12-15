@extends('layouts.app')

@section('title', 'Orderan Masuk')

@section('content')
<div class="container mx-auto mt-32 p-6 bg-white shadow rounded">

    <h2 class="text-2xl font-bold mb-4 text-green-700">Orderan Masuk</h2>

    @if(session('success'))
        <div class="p-3 mb-4 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    @forelse ($orders as $order)
        <div class="p-4 border-b">

            <p class="font-semibold">Produk: {{ $order->product->name }}</p>
            <p>Pembeli: {{ $order->buyer->name }}</p>

            <p>Jumlah: <b>{{ $order->qty }}</b></p>

            <p>Total Harga:
                <b>Rp {{ number_format($order->total_price, 0, ',', '.') }}</b>
            </p>

            <p>
             Metode Pembayaran:
            <b class="uppercase">
             {{ $order->payment_method }}
            </b>
         </p>


            <p>Status:
                <span class="font-bold text-yellow-600">{{ ucfirst($order->status) }}</span>
            </p>

            {{-- Update status --}}
            <form action="{{ route('seller.orders.update', $order->id) }}" method="POST">
            @csrf
            @method('PUT')

                <select name="status" class="border px-3 py-2 rounded">
                    <option value="pending"   {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="accepted"  {{ $order->status == 'accepted' ? 'selected' : '' }}>Terima</option>
                    <option value="rejected"  {{ $order->status == 'rejected' ? 'selected' : '' }}>Tolak</option>
                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                </select>

                <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    Update
                </button>
            </form>

        </div>
    @empty
        <p class="text-gray-600">Belum ada order masuk.</p>
    @endforelse

</div>
@endsection
