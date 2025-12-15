<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use App\Models\Order;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'total_product' => Product::count(),
            'total_users' => User::count(),
            'total_orders' => Order::count()
        ]);
}
     public function sellers()
{
    $sellers = User::where('role', 'seller')->get();
    return view('admin.sellers.index', compact('sellers'));
}

public function buyers()
{
    $buyers = User::where('role', 'buyer')->get();
    return view('admin.buyers.index', compact('buyers'));
}

public function orders()
{
    $orders = Order::with('user')->latest()->get();
    return view('admin.orders.index', compact('orders'));
}

    }

