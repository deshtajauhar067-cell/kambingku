<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // TAMPILKAN SEMUA PRODUK (ADMIN + BUYER)
    public function index()
{
    $products = Product::all();

    // Cek apakah halaman admin
    if (request()->is('admin/*')) {
        return view('admin.products.index', compact('products'));
    }

    return view('products.index', compact('products'));
}


    // FORM TAMBAH PRODUK
    public function create()
    {
        return view('admin.products.create');
    }

    // SIMPAN PRODUK BARU
    public function store(Request $request)
    {
        $data = $request->all();

    // Upload gambar
    $path = $request->file('image')->store('products', 'public');
    $data['image'] = $path;

    // Seller ID = ID user yang sedang login (admin atau seller)
    $data['seller_id'] = auth()->id();

    Product::create($data);

    return redirect()->route('admin.products.index')
        ->with('success', 'Produk berhasil ditambah!');
    }

    // DETAIL PRODUK PUBLIC
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    // FORM EDIT (ADMIN)
    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    // UPDATE PRODUK (ADMIN)
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'weight' => 'required',
            'image' => 'nullable|image',
            'description' => 'nullable'
        ]);

        if ($request->image) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    // HAPUS (ADMIN)
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }
}
