<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //READ: menampilkan semua kategori
    public function index()
    {
        $categories = Category::all();
        //PERBAIKAN: mengembalikan tampilan halaman index, bukan JSON
        return view('categories.index', compact('categories'));
    }

    //CREATE: form tambah kategori
    public function create()
    {
        return view('categories.create');
    }

    //STORE: simpan kategori baru
    public function store(Request $request)
    {
        //PERBAIKAN: tampung hasil validasi ke variabel
        $validated = $request->validate([
            'name' => 'required|max:255'
        ]);

        Category::create($validated);

        //PERBAIKAN: redirect ke halaman index disertai session pesan sukses
        return redirect()->route('categories.index')
            ->with('Success', 'Kategori Berhasil Ditambahkan');
    }

    //READ: menampilkan detail kategori
    public function show(string $id)
    {
        $category = Category::findOrFail($id);
        //PERBAIKAN: kembalikan view show
        return view('categories.show', compact('category'));
    }

    //UPDATE: Form update kategori
    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        return view('categories.edit', compact('category'));
    }

    //UPDATE: update kategori
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|max:255'
        ]);

        $category = Category::findOrfail($id);
        $category->update($validated);

        //PERBAIKAN: redirect kembali ke index setelah berhasil update
        return redirect()->route('categories.index')
            ->with('success', 'Kategori Berhasil Diperbarui');
    }

    //DELETE: kategori berhasil dihapus
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        //PERBAIKAN: redirect kembali ke index setelah hapus
        return redirect()->route('categories.index')
            ->with('success', 'Kategori Berhasil Dihapus');
    }
}
