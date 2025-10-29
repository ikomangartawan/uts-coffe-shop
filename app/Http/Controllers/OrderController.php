<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // 🧾 Tampilkan daftar pesanan + pencarian + pagination
    public function index(Request $request)
    {
        $query = Order::with('products');

        // 🔍 Pencarian berdasarkan nama pelanggan / status / produk
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', "%$search%")
                  ->orWhere('status', 'like', "%$search%")
                  ->orWhereHas('products', function ($p) use ($search) {
                      $p->where('name', 'like', "%$search%");
                  });
            });
        }

        // 🔢 Pagination 10 data per halaman
        $orders = $query->orderByDesc('id')->paginate(10);

        return view('orders.index', compact('orders'));
    }

    // ➕ Form tambah pesanan
    public function create()
    {
        $products = Product::orderBy('name', 'asc')->get();
        return view('orders.create', compact('products'));
    }

    // 💾 Simpan pesanan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name'  => 'required|string|max:255',
            'status'         => 'required|string|in:pending,completed,cancelled',
            'products'       => 'required|array|min:1',
            'products.*'     => 'exists:products,id',
            'quantities'     => 'required|array',
            'quantities.*'   => 'required|numeric|min:1',
        ]);

        // Buat pesanan awal
        $order = Order::create([
            'customer_name' => $validated['customer_name'],
            'status'        => $validated['status'],
            'total_price'   => 0,
        ]);

        // Hitung total & attach produk
        $total = 0;
        foreach ($validated['products'] as $index => $productId) {
            $product  = Product::findOrFail($productId);
            $quantity = $validated['quantities'][$index];
            $subtotal = $product->price * $quantity;

            $order->products()->attach($productId, [
                'quantity' => $quantity,
                'price'    => $product->price,
            ]);

            $total += $subtotal;
        }

        $order->update(['total_price' => $total]);

        return redirect()->route('orders.index')
                         ->with('success', 'Pesanan berhasil dibuat!');
    }

    // 👁️ Lihat detail pesanan
    public function show($id)
    {
        $order = Order::with('products')->findOrFail($id);
        return view('orders.show', compact('order'));
    }

    // ✏️ Form Edit Pesanan
    public function edit($id)
    {
        $order = Order::with('products')->findOrFail($id);
        $products = Product::orderBy('name', 'asc')->get();
        return view('orders.edit', compact('order', 'products'));
    }

    // 🔄 Update Pesanan
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'customer_name'  => 'required|string|max:255',
            'status'         => 'required|string|in:pending,completed,cancelled',
            'products'       => 'required|array|min:1',
            'products.*'     => 'exists:products,id',
            'quantities'     => 'required|array',
            'quantities.*'   => 'required|numeric|min:1',
        ]);

        $order->update([
            'customer_name' => $validated['customer_name'],
            'status'        => $validated['status'],
        ]);

        $order->products()->detach();
        $total = 0;

        foreach ($validated['products'] as $index => $productId) {
            $product  = Product::findOrFail($productId);
            $quantity = $validated['quantities'][$index];
            $subtotal = $product->price * $quantity;

            $order->products()->attach($productId, [
                'quantity' => $quantity,
                'price'    => $product->price,
            ]);

            $total += $subtotal;
        }

        $order->update(['total_price' => $total]);

        return redirect()->route('orders.index')
                         ->with('success', 'Pesanan berhasil diperbarui!');
    }

    // 🗑️ Hapus pesanan
    public function destroy(Order $order)
    {
        $order->products()->detach();
        $order->delete();

        return redirect()->route('orders.index')
                         ->with('success', 'Pesanan berhasil dihapus!');
    }
}
