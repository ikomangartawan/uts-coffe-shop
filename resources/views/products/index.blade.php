@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-amber-50 to-amber-100">
    <div class="container mx-auto px-6 py-8">

        {{-- 🏷️ Header --}}
        <h1 class="text-3xl font-bold text-amber-800 mb-6 flex items-center gap-2">
            ☕ <span>Daftar Produk</span>
        </h1>

        {{-- 🔘 Tombol Aksi & Pencarian --}}
        <div class="flex flex-wrap justify-between items-center mb-6 gap-4">
            <div class="flex gap-3">
                <a href="{{ route('dashboard') }}" 
                   class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
                    ← Kembali ke Dashboard
                </a>
                <a href="{{ route('products.create') }}" 
                   class="bg-amber-800 text-white px-4 py-2 rounded-lg hover:bg-amber-900 transition">
                    + Tambah Produk
                </a>
            </div>

            {{-- 🔍 Pencarian & Filter --}}
            <form method="GET" action="{{ route('products.index') }}" class="flex flex-wrap gap-2">
                {{-- Input Pencarian --}}
                <input type="text" 
                       name="search" 
                       placeholder="Cari produk..." 
                       value="{{ request('search') }}"
                       class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-400 w-64">

                {{-- Dropdown Filter Kategori --}}
                <select name="category_id" 
                        class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-400">
                    <option value="">-- Semua Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" 
                            {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                {{-- Tombol Filter --}}
                <button type="submit" 
                        class="bg-amber-700 text-white px-4 py-2 rounded-lg hover:bg-amber-800 transition">
                    Filter
                </button>

                {{-- Tombol Reset --}}
                <a href="{{ route('products.index') }}" 
                   class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition">
                   Reset
                </a>
            </form>
        </div>

        {{-- 📋 Daftar Produk --}}
        @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($products as $product)
                    <div class="bg-white shadow-lg rounded-xl p-6 flex flex-col justify-between border border-gray-100 hover:shadow-xl transition duration-300">
                        <div>
                            {{-- 🏷️ Nama Produk --}}
                            <h3 class="text-lg font-semibold text-amber-800 mb-1">
                                ☕ {{ $product->name }}
                            </h3>

                            {{-- 💸 Harga --}}
                            <p class="text-gray-700 mb-2 font-medium">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </p>

                            {{-- 🗂️ Kategori --}}
                            <p class="text-sm text-gray-500 mb-3">
                                Kategori: <span class="font-semibold">{{ $product->category->name ?? 'Tidak ada' }}</span>
                            </p>

                            {{-- 📖 Deskripsi --}}
                            <p class="text-gray-600 text-sm">
                                {{ $product->description ?? 'Tidak ada deskripsi' }}
                            </p>
                        </div>

                        {{-- ⚙️ Tombol Aksi --}}
                        <div class="flex justify-between items-center pt-4 mt-4 border-t border-gray-200">
                            <a href="{{ route('products.edit', $product->id) }}" 
                               class="bg-yellow-500 text-white px-3 py-1 rounded-lg hover:bg-yellow-600 transition">
                                ✏️ Edit
                            </a>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" 
                                  onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="bg-red-500 text-white px-3 py-1 rounded-lg hover:bg-red-600 transition">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- 🌿 Pagination --}}
            <div class="mt-8 flex justify-center">
                {{ $products->links() }}
            </div>
        @else
            <div class="bg-yellow-50 border-l-4 border-yellow-400 text-yellow-800 p-4 rounded-lg shadow-sm">
                Belum ada produk ☕
                <a href="{{ route('products.create') }}" class="underline text-amber-700">Tambah produk sekarang</a>
            </div>
        @endif
    </div>
</div>
@endsection
