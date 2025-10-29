<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // 📦 Daftar semua kategori + fitur pencarian + pagination
    public function index(Request $request)
    {
        $query = Category::query();

        // 🔍 Jika ada pencarian
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // 🔢 Pagination aktif (2 item per halaman)
        $categories = $query->orderByDesc('id')->paginate(2);

        // 🔄 Menyertakan parameter pencarian agar tetap ada saat berpindah halaman
        $categories->appends($request->only('search'));

        return view('categories.index', compact('categories'));
    }

    // ➕ Form tambah kategori
    public function create()
    {
        return view('categories.create');
    }

    // 💾 Simpan kategori baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
        ]);

        Category::create($validated);

        return redirect()->route('categories.index')
                         ->with('success', 'Kategori berhasil ditambahkan!');
    }

    // 👀 Lihat detail kategori dan produk terkait
    public function show($id)
    {
        $category = Category::with('products')->findOrFail($id);
        return view('categories.show', compact('category'));
    }

    // ✏️ Form edit kategori
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('categories.edit', compact('category'));
    }

    // 🔄 Update kategori
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name'        => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')
                         ->with('success', 'Kategori berhasil diperbarui!');
    }

    // 🗑️ Hapus kategori
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('categories.index')
                         ->with('success', 'Kategori berhasil dihapus!');
    }
}
