<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerProductController extends Controller
{
    public function index()
    {
        $products = Product::where('seller_id', Auth::id())->get();
        return view('seller.products.index', compact('products'));
    }

    public function create()
    {
        return view('seller.products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'weight' => 'required',
            'stock' => 'required|integer|min:0',
            'image' => 'required|image',
            'description' => 'nullable'
        ]);

        $path = $request->file('image')->store('products', 'public');

        $data['image'] = $path;
        $data['seller_id'] = Auth::id();

        Product::create($data);

        return redirect()->route('seller.products.index')->with('success', 'Produk berhasil ditambah!');
    }

    public function edit(Product $product)
    {
        if ($product->seller_id !== Auth::id()) {
            abort(403);
        }

        return view('seller.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        if ($product->seller_id !== Auth::id()) {
            abort(403);
        }

        $data = $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'weight' => 'required',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image',
            'description' => 'nullable'
        ]);

        if ($request->image) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }

        $product->update($data);

        return redirect()->route('seller.products.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        if ($product->seller_id !== Auth::id()) {
            abort(403);
        }

        $product->delete();
        return redirect()->route('seller.products.index')->with('success', 'Produk berhasil dihapus!');
    }
}
