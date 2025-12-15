@extends('layouts.admin')

@section('content')

<h2 class="fw-bold mb-4">Orderan Masuk</h2>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Produk</th>
            <th>Pembeli</th>
            <th>Total Harga</th>
            <th>Status</th>
            <th>Chat</th>
        </tr>
    </thead>

    <tbody>
    @foreach($orders as $order)
    <tr>
        <td>{{ $order->product->name }}</td>
        <td>{{ $order->buyer->name }}</td>
        <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
        <td>
            <form action="{{ route('seller.orders.update', $order->id) }}" method="POST">
                @csrf
                @method('PUT')

                <select name="status" class="border p-2">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="accepted" {{ $order->status == 'accepted' ? 'selected' : '' }}>Diterima</option>
                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Dikirim</option>
                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                </select>

                <button class="bg-blue-600 text-white px-3 py-1 rounded">Update</button>
            </form>
        </td>

        <td>
            <a href="https://wa.me/{{ $order->buyer->phone }}?text=Halo%20saya%20seller%20pesanan%20{{ $order->id }}"
               class="bg-green-600 text-white px-3 py-1 rounded">
               Chat Buyer
            </a>
        </td>
    </tr>
    @endforeach
    </tbody>

</table>

@endsection
