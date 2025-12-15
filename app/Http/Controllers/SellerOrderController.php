<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class SellerOrderController extends Controller
{
    // ========================================
    // LIST ORDER MASUK
    // ========================================
    public function index()
    {
        $orders = Order::with(['buyer', 'product'])
            ->where('seller_id', auth()->id())
            ->latest()
            ->get();

        $newOrders = Order::where('seller_id', auth()->id())
            ->where('status', 'pending')
            ->count();

        return view('seller.orders.index', compact('orders', 'newOrders'));
    }

    // ========================================
    // HALAMAN DETAIL ORDER
    // ========================================
    public function show(Order $order)
    {
        if ($order->seller_id !== auth()->id()) {
            abort(403);
        }

        return view('seller.orders.show', compact('order'));
    }

    // ========================================
    // UPDATE STATUS ORDER
    // ========================================
    public function update(Request $request, Order $order)
    {
        if ($order->seller_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'status' => 'required|in:pending,accepted,rejected,completed'
        ]);

        $order->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    // ========================================
    // NOTIFIKASI AJAX
    // ========================================
    public function notifications()
    {
        $count = Order::where('seller_id', auth()->id())
            ->where('status', 'pending')
            ->count();

        return response()->json(['new_orders' => $count]);
    }
}
