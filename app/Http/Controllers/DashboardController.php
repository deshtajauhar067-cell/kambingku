<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\Order;

class DashboardController extends Controller
{
    // Redirect universal
    public function index()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        return match ($user->role) {
            'admin'  => redirect()->route('admin.dashboard'),
            'seller' => redirect()->route('seller.dashboard'),
            default  => redirect()->route('buyer.dashboard'),
        };
    }

    // Admin Dashboard
    public function admin()
    {
        return view('admin.dashboard', [
            'productCount'      => Product::count(),
            'sellerCount'       => User::where('role', 'seller')->count(),
            'buyerCount'        => User::where('role', 'buyer')->count(),
            'transactionCount'  => Transaction::count(),
        ]);
    }

    // Seller Dashboard
    public function seller()
    {
        $sellerId = Auth::id();

        // Produk seller
        $myProducts      = Product::where('seller_id', $sellerId)->get();
        $myProductCount  = $myProducts->count();

        // Total penjualan (Transaction)
        $mySales = Transaction::whereIn('product_id', $myProducts->pluck('id'))->count();

        // Order pending untuk notifikasi
        $newOrders = Order::where('seller_id', $sellerId)
                            ->where('status', 'pending')
                            ->count();

        // Order terbaru
        $recentOrders = Order::where('seller_id', $sellerId)
                            ->latest()
                            ->limit(5)
                            ->get();

        return view('seller.dashboard', compact(
            'myProducts',
            'myProductCount',
            'mySales',
            'newOrders',
            'recentOrders'
        ));
    }

    // Buyer Dashboard
    public function buyer()
    {
        $userId = Auth::id();
        $orders = Transaction::where('user_id', $userId)->get();

        return view('buyer.dashboard', [
            'orders'     => $orders,
            'orderCount' => $orders->count(),
        ]);
    }
}
