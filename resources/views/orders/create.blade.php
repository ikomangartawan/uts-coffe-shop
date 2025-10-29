@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">
    <h1 class="text-3xl font-bold text-amber-800 mb-6">➕ Tambah Pesanan</h1>

    <a href="{{ route('orders.index') }}" 
       class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
        ← Kembali
    </a>

    <form action="{{ route('orders.store') }}" method="POST" class="bg-white shadow-md rounded-lg p-6 mt-6">
        @csrf

        {{-- 🧍 Nama Pelanggan --}}
        <div class="mb-4">
            <label class="block font-semibold text-gray-700 mb-2">Nama Pelanggan</label>
            <input type="text" name="customer_name" 
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-400"
                   required>
        </div>

        {{-- 📦 Status Pesanan --}}
        <div class="mb-4">
            <label class="block font-semibold text-gray-700 mb-2">Status Pesanan</label>
            <select name="status" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-400">
                <option value="pending">Pending</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>

        {{-- ☕ Produk yang dipesan --}}
        <div class="mb-6">
            <label class="block font-semibold text-gray-700 mb-2">Pilih Produk</label>

            <div id="product-list">
                <div class="flex gap-3 mb-3">
                    <select name="products[]" class="border border-gray-300 rounded-lg px-4 py-2 w-1/2 focus:ring-2 focus:ring-amber-400" required>
                        <option value="">-- Pilih Produk --</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }} - Rp{{ number_format($product->price, 0, ',', '.') }}</option>
                        @endforeach
                    </select>

                    <input type="number" name="quantities[]" placeholder="Jumlah" min="1"
                           class="border border-gray-300 rounded-lg px-4 py-2 w-1/4 focus:ring-2 focus:ring-amber-400" required>

                    <button type="button" onclick="removeProduct(this)" 
                            class="bg-red-500 text-white px-3 py-2 rounded-lg hover:bg-red-600 transition">
                        ✖
                    </button>
                </div>
            </div>

            <button type="button" onclick="addProduct()" 
                    class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition">
                + Tambah Produk
            </button>
        </div>

        {{-- 💾 Tombol Simpan --}}
        <div class="text-right">
            <button type="submit" 
                    class="bg-amber-700 text-white px-6 py-2 rounded-lg hover:bg-amber-800 transition">
                Simpan Pesanan
            </button>
        </div>
    </form>
</div>

{{-- ✨ Script tambah/hapus produk --}}
<script>
function addProduct() {
    const container = document.getElementById('product-list');
    const newRow = document.createElement('div');
    newRow.classList.add('flex', 'gap-3', 'mb-3');
    newRow.innerHTML = `
        <select name="products[]" class="border border-gray-300 rounded-lg px-4 py-2 w-1/2 focus:ring-2 focus:ring-amber-400" required>
            <option value="">-- Pilih Produk --</option>
            @foreach($products as $product)
                <option value="{{ $product->id }}">{{ $product->name }} - Rp{{ number_format($product->price, 0, ',', '.') }}</option>
            @endforeach
        </select>
        <input type="number" name="quantities[]" placeholder="Jumlah" min="1"
               class="border border-gray-300 rounded-lg px-4 py-2 w-1/4 focus:ring-2 focus:ring-amber-400" required>
        <button type="button" onclick="removeProduct(this)" 
                class="bg-red-500 text-white px-3 py-2 rounded-lg hover:bg-red-600 transition">
            ✖
        </button>
    `;
    container.appendChild(newRow);
}

function removeProduct(button) {
    button.parentElement.remove();
}
</script>
@endsection
