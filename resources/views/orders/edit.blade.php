@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">
    <h1 class="text-3xl font-bold text-amber-800 mb-6 flex items-center gap-2">
        ✏️ Edit Pesanan
    </h1>

    {{-- 🔙 Tombol kembali --}}
    <a href="{{ route('orders.index') }}" 
       class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition inline-block mb-6">
        ← Kembali ke Daftar Pesanan
    </a>

    {{-- 🧾 Form Edit --}}
    <form method="POST" action="{{ route('orders.update', $order->id) }}" class="bg-white p-6 rounded-xl shadow-md space-y-6">
        @csrf
        @method('PUT')

        {{-- Nama pelanggan --}}
        <div>
            <label class="block text-gray-700 font-semibold mb-2">Nama Pelanggan</label>
            <input type="text" name="customer_name" value="{{ old('customer_name', $order->customer_name) }}"
                   class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:ring-2 focus:ring-amber-400 focus:outline-none" required>
        </div>

        {{-- Status --}}
        <div>
            <label class="block text-gray-700 font-semibold mb-2">Status</label>
            <select name="status" class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:ring-2 focus:ring-amber-400 focus:outline-none" required>
                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>

        {{-- Produk --}}
        <div>
            <label class="block text-gray-700 font-semibold mb-2">Produk & Jumlah</label>

            <div id="product-list" class="space-y-4">
                @foreach ($products as $product)
                    @php
                        $pivot = $order->products->firstWhere('id', $product->id)?->pivot;
                    @endphp
                    <div class="flex items-center gap-4 border p-3 rounded-lg">
                        <input type="checkbox" name="products[]" value="{{ $product->id }}" 
                            {{ $pivot ? 'checked' : '' }}
                            class="w-5 h-5 text-amber-600 rounded border-gray-300 focus:ring-amber-400">
                        <span class="flex-1 text-gray-700 font-medium">{{ $product->name }}</span>
                        <span class="text-gray-500 text-sm">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                        <input type="number" name="quantities[]" min="1"
                            value="{{ $pivot ? $pivot->quantity : 1 }}"
                            class="w-20 border border-gray-300 rounded-lg px-2 py-1 focus:ring-2 focus:ring-amber-400 focus:outline-none">
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Tombol Simpan --}}
        <div class="flex justify-end gap-3">
            <a href="{{ route('orders.index') }}" 
               class="bg-gray-300 text-gray-700 px-5 py-2 rounded-lg hover:bg-gray-400 transition">
                Batal
            </a>
            <button type="submit" 
                    class="bg-amber-700 text-white px-5 py-2 rounded-lg hover:bg-amber-800 transition">
                💾 Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
