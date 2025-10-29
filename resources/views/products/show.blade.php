@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">
    {{-- 🏷️ Header --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-amber-800 flex items-center gap-2">
            ☕ Detail Produk
        </h1>
        <a href="{{ route('products.index') }}" 
           class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
            ← Kembali
        </a>
    </div>

    {{-- 📋 Detail Produk --}}
    <div class="bg-white shadow-lg rounded-xl p-6">
        <div class="flex flex-col md:flex-row gap-6">
            {{-- 🧾 Info Produk --}}
            <div class="w-full md:w-2/3 space-y-4">
                <h2 class="text-2xl font-semibold text-amber-900">{{ $product->name }}</h2>
                <p class="text-lg text-gray-700">
                    <strong>Kategori:</strong> {{ $product->category->name ?? '-' }}
                </p>
                <p class="text-xl font-bold text-amber-700">
                    Harga: Rp{{ number_format($product->price, 0, ',', '.') }}
                </p>
                <p class="text-gray-600">
                    <strong>Deskripsi:</strong> 
                    {{ $product->description ?? 'Belum ada deskripsi untuk produk ini.' }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
