@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">
    {{-- 🏷️ Header --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-amber-800 flex items-center gap-2">
            📄 Detail Kategori
        </h1>
        <a href="{{ route('categories.index') }}" 
           class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
            ← Kembali
        </a>
    </div>

    {{-- 📋 Detail Kategori --}}
    <div class="bg-white shadow-lg rounded-xl p-6 mb-6">
        <h2 class="text-2xl font-semibold text-amber-800 mb-3">
            ☕ {{ $category->name }}
        </h2>

        <div class="space-y-2 text-gray-700">
            <p>
                <strong>Dibuat:</strong> 
                {{ $category->created_at ? $category->created_at->format('d M Y') : '-' }}
            </p>
            <p>
                <strong>Deskripsi:</strong> 
                {{ $category->description ?? 'Tidak ada deskripsi.' }}
            </p>
        </div>
    </div>

    {{-- 🧃 Produk di Kategori Ini --}}
    <div class="bg-white shadow-lg rounded-xl p-6">
        <h3 class="text-xl font-semibold text-amber-800 mb-4">
            📦 Produk di Kategori Ini
        </h3>

        @if($category->products && $category->products->count() > 0)
            <ul class="divide-y divide-gray-200">
                @foreach($category->products as $product)
                    <li class="py-3 flex justify-between items-center hover:bg-amber-50 transition">
                        <div>
                            <p class="font-medium text-gray-800">{{ $product->name }}</p>
                            <p class="text-sm text-gray-500 italic">
                                {{ $product->description ?? 'Tanpa deskripsi' }}
                            </p>
                        </div>
                        <span class="font-semibold text-gray-700">
                            Rp{{ number_format($product->price, 0, ',', '.') }}
                        </span>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="text-gray-500 italic text-center py-3">
                Belum ada produk dalam kategori ini.
            </div>
        @endif
    </div>
</div>
@endsection
