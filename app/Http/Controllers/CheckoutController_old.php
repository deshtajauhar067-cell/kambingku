<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function checkout(Product $product)
    {
        Order::create([
            'buyer_id' => Auth::id(),
            'seller_id' => $product->user_id,
            'product_id' => $product->id,
            'quantity' => 1,
            'total_price' => $product->price,
            'status' => 'pending'
        ]);

        return redirect('/orders')->with('success', 'Pesanan berhasil dibuat!');
    }
}
