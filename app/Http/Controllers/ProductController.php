<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
    //tampilkan semua produk
    public function index()
    {
        $products = Product::with('category')->get();
        //mengembalikan nilai sebagai output
        return view('products.index', compact('products'));
    }

    //tambah produk baru
    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    //simpan produk
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'price' => 'required|numeric|min:6',
            'category_id' => 'required|exists:category, id',
        ]);

        //gunakan validasi langsung
        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'produk berhasil ditambahkan');
    }

    //tampilkan detail produk
    public function show(string $id)
    {
        $product = Product::with('category')->findOrFail($id);
        //mengembalikan nilai
        return view('products.show', compact('product'));
    }

    //edit data produk
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();

        return view('products.show', compact('product, categories'));
    }

    //update produk tertentu
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'price' => 'required|numeric|min:6',
            'category_id' => 'required|exists:categories, id',
        ]);

        $product = Product::findOrFail($id);
        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'produk berhasil diperbarui');
    }

    //hapus produk
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'produk berhasil dihapus');
    }
}
