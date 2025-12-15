@extends('layouts.admin')

@section('content')

<h2 class="fw-bold mb-4">Dashboard Admin</h2>

{{-- QUICK ACTION BUTTONS --}}
<div class="mb-4">
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
            <i class="bi bi-speedometer2"></i> Beranda Admin
        </a>

        <a href="{{ route('admin.products.index') }}" class="btn btn-dark">
            <i class="bi bi-box-seam"></i> Kelola Produk
        </a>

        <a href="#" class="btn btn-success">
            <i class="bi bi-shop"></i> Kelola Seller
        </a>

        <a href="#" class="btn btn-warning text-dark">
            <i class="bi bi-people"></i> Kelola Buyer
        </a>

        <a href="#" class="btn btn-info text-dark">
            <i class="bi bi-cart-check"></i> Kelola Pesanan
        </a>

        <a href="{{ route('admin.contact') }}" class="btn btn-secondary">
            <i class="bi bi-envelope"></i> Kelola Kontak
        </a>
    </div>
</div>

{{-- STATISTIC CARDS --}}
<div class="row g-4">

    <!-- Total Produk -->
    <div class="col-md-3">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body text-center">
                <i class="bi bi-box-seam text-primary mb-2" style="font-size: 42px;"></i>
                <h6 class="text-muted mb-0">Total Produk</h6>
                <h2 class="fw-bold">{{ $productCount }}</h2>
            </div>
        </div>
    </div>

    <!-- Total Seller -->
    <div class="col-md-3">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body text-center">
                <i class="bi bi-shop text-success mb-2" style="font-size: 42px;"></i>
                <h6 class="text-muted mb-0">Total Seller</h6>
                <h2 class="fw-bold">{{ $sellerCount }}</h2>
            </div>
        </div>
    </div>

    <!-- Total Buyer -->
    <div class="col-md-3">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body text-center">
                <i class="bi bi-people text-warning mb-2" style="font-size: 42px;"></i>
                <h6 class="text-muted mb-0">Total Buyer</h6>
                <h2 class="fw-bold">{{ $buyerCount }}</h2>
            </div>
        </div>
    </div>

    <!-- Total Transaksi -->
    <div class="col-md-3">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body text-center">
                <i class="bi bi-cash-stack text-danger mb-2" style="font-size: 42px;"></i>
                <h6 class="text-muted mb-0">Total Transaksi</h6>
                <h2 class="fw-bold">{{ $transactionCount }}</h2>
            </div>
        </div>
    </div>

</div>

{{-- FOOTER SHORTCUT --}}
<div class="text-center mt-5">
    <a href="{{ route('home') }}" class="btn btn-outline-secondary px-4">
        <i class="bi bi-arrow-left"></i> Kembali ke Home
    </a>
</div>

@endsection
