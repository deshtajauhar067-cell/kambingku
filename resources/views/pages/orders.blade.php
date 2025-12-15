@extends('layouts.app')
@section('title','Pesanan Saya')

@section('content')
<div class="container mx-auto py-12">
  <h2 class="text-2xl font-bold mb-6">Daftar Pesanan</h2>

  @if(session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
  @endif

  @if($orders->isEmpty())
    <p class="text-gray-600">Belum ada pesanan.</p>
  @else
    <div class="space-y-4">
      @foreach($orders as $o)
        <div class="bg-white border rounded p-4 flex justify-between items-center">
          <div>
            <div class="font-semibold">{{ $o->product_name }} <span class="text-sm text-gray-500">x{{ $o->qty }}</span></div>
            <div class="text-sm text-gray-600">Rp {{ number_format($o->total_price,0,',','.') }}</div>
            <div class="text-sm text-gray-500">Status: <span class="font-medium">{{ ucfirst($o->status) }}</span></div>
            <div class="text-sm text-gray-400">Pesanan: {{ $o->created_at->format('d M Y H:i') }}</div>
          </div>

          <div class="text-right">
            <a href="{{ route('products.show', $o->product_id) }}" class="text-sm text-green-600">Lihat Produk</a>
          </div>
        </div>
      @endforeach
    </div>
  @endif
</div>
@endsection
