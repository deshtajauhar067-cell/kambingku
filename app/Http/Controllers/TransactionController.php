<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $orders = Order::where('buyer_id', $userId)->latest()->get();

        return view('buyer.orders', [
            'orders' => $orders,
            'orderCount' => $orders->count(),
        ]);
    }

    // ====================
    // FORM CHECKOUT
    // ====================
    public function checkoutForm(Product $product)
    {
        return view('buyer.checkout', compact('product'));
    }

    // ====================
    // PROSES CHECKOUT
    // ====================
    public function checkoutProcess(Request $request, Product $product)
    {
       $request->validate([
        'shipping_name' => 'required',
        'shipping_phone' => 'required',
        'shipping_address' => 'required',
        'shipping_city' => 'required',
        'shipping_province' => 'required',
        'shipping_postal_code' => 'required',
        'payment_method' => 'required|in:cod,transfer',
    ]);

    // 🔐 TRANSAKSI AMAN
    DB::transaction(function () use ($request, $product) {

        // 🔒 LOCK PRODUK
        $product = Product::where('id', $product->id)->lockForUpdate()->first();

        // ❌ CEGAH STOK HABIS
        if ($product->stock <= 0) {
            abort(400, 'Stok produk habis.');
        }

        // ➖ KURANGI STOK
        $product->decrement('stock', 1);

        // 📸 UPLOAD BUKTI TRANSFER (JIKA TRANSFER)
$proofPath = null;

if ($request->payment_method === 'transfer') {
    $request->validate([
        'payment_proof' => 'required|image|max:2048',
    ]);

    $proofPath = $request->file('payment_proof')
        ->store('payment_proofs', 'public');
}

        // 📦 BUAT ORDER
        Order::create([
            'buyer_id' => auth()->id(),
            'seller_id' => $product->seller_id,
            'product_id' => $product->id,
            'qty' => 1,
            'total_price' => $product->price,
            'payment_method' => $request->payment_method,
            'payment_proof' => $proofPath,
            'status' => $request->payment_method === 'transfer'
                        ? 'waiting_verification'
                        : 'pending',

            // SHIPPING
            'shipping_name' => $request->shipping_name,
            'shipping_phone' => $request->shipping_phone,
            'shipping_address' => $request->shipping_address,
            'shipping_city' => $request->shipping_city,
            'shipping_province' => $request->shipping_province,
            'shipping_postal_code' => $request->shipping_postal_code,
        ]);
    });

    return redirect()->route('buyer.orders')
        ->with('success', 'Pesanan berhasil dibuat.');
}
}
