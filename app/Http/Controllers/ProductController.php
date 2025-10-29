<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * 📦 Menampilkan daftar produk dengan pencarian, filter kategori & pagination
     */
    public function index(Request $request)
    {
        $query = Product::with('category');

        // 🔍 Filter pencarian berdasarkan nama produk
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // 🗂️ Filter berdasarkan kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->orderByDesc('id')->paginate(8);

        // 🌿 Pastikan pagination membawa parameter filter dan search
        $products->appends($request->only(['search', 'category_id']));

        // 🧃 Ambil semua kategori untuk dropdown filter
        $categories = Category::orderBy('name')->get();

        // 🔙 Kirim data ke view
        return view('products.index', compact('products', 'categories'));
    }

    /**
     * ➕ Form tambah produk baru
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get(); // ambil semua kategori
        return view('products.create', compact('categories'));
    }

    /**
     * 💾 Simpan produk baru ke database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:150',
            'price'       => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        Product::create($validated);

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * ✏️ Form edit produk
     */
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * 🔄 Update data produk
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:150',
            'price'       => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * 🗑️ Hapus produk
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil dihapus!');
    }
}
