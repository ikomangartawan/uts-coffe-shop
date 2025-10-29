@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-10">
    {{-- 🏷️ Judul --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-amber-900">✏️ Edit Produk</h1>
        <a href="{{ route('products.index') }}" 
           class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
           ← Kembali
        </a>
    </div>

    {{-- 🧾 Form Edit Produk --}}
    <div class="bg-white shadow-lg rounded-2xl p-6">
        <form action="{{ route('products.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Nama Produk --}}
            <div class="mb-5">
                <label class="block text-gray-700 font-semibold mb-2">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-400 focus:outline-none">
            </div>

            {{-- Harga --}}
            <div class="mb-5">
                <label class="block text-gray-700 font-semibold mb-2">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-400 focus:outline-none">
            </div>

            {{-- Kategori --}}
            <div class="mb-5">
                <label class="block text-gray-700 font-semibold mb-2">Kategori</label>
                <select name="category_id" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-400 focus:outline-none">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" 
                            {{ $product->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Deskripsi (opsional) --}}
            <div class="mb-5">
                <label class="block text-gray-700 font-semibold mb-2">Deskripsi (opsional)</label>
                <textarea name="description" rows="3"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-400 focus:outline-none">{{ old('description', $product->description) }}</textarea>
            </div>

            {{-- Tombol Simpan --}}
            <div class="flex justify-end">
                <button type="submit" 
                        class="px-5 py-2 bg-amber-600 text-white font-semibold rounded-lg hover:bg-amber-700 transition">
                    💾 Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
