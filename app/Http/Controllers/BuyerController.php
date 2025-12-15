<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class BuyerController extends Controller
{
    public function dashboard()
    {
        $orders = Order::where('buyer_id', Auth::id())
            ->with(['product', 'seller'])
            ->latest()
            ->limit(5)
            ->get();

        return view('buyer.dashboard', compact('orders'));
    }

    public function orders()
    {
        $orders = Order::where('buyer_id', auth()->id())
            ->with(['product', 'seller'])
            ->latest()
            ->get();

        return view('buyer.orders', compact('orders'));
    }
}
