<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order; // atau Transaction, sesuai tabel pesanan

class SellerController extends Controller
{
    public function orders()
    {
        $sellerId = Auth::id();
        $orders = Order::where('seller_id', $sellerId)->latest()->get();

        $totalSales = Order::where('seller_id', auth()->id())
                   ->where('status', 'completed')
                   ->sum('total_price');

        return view('seller.orders', [
    'orders' => $orders,
    'totalSales' => $totalSales
]);

    }
}
