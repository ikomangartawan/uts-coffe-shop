@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">

    {{-- 🏷️ Header --}}
    <h1 class="text-3xl font-bold text-amber-800 mb-6 flex items-center gap-2">
        📦 Daftar Kategori
    </h1>

    {{-- 🔘 Tombol Aksi --}}
    <div class="flex justify-between items-center mb-6">
        <div class="flex gap-3">
            <a href="{{ route('dashboard') }}" 
               class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
                ← Kembali ke Dashboard
            </a>
            <a href="{{ route('categories.create') }}" 
               class="bg-amber-700 text-white px-4 py-2 rounded-lg hover:bg-amber-800 transition">
                + Tambah Kategori
            </a>
        </div>

        {{-- 🔍 Pencarian --}}
        <form method="GET" action="{{ route('categories.index') }}" class="flex gap-2">
            <input type="text" 
                   name="search" 
                   placeholder="Cari kategori..." 
                   value="{{ request('search') }}"
                   class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-400 w-64">
            <button type="submit" 
                    class="bg-amber-600 text-white px-4 py-2 rounded-lg hover:bg-amber-700 transition">
                Cari
            </button>
            <a href="{{ route('categories.index') }}" 
               class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition">
               Reset
            </a>
        </form>
    </div>

    {{-- 📋 Daftar Kategori --}}
    @if($categories->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($categories as $category)
                <div class="bg-white shadow-md rounded-xl p-6 flex flex-col justify-between hover:shadow-lg transition border border-gray-100">
                    <div>
                        <h3 class="text-lg font-semibold text-amber-800 mb-1 flex items-center gap-2">
                            ☕ {{ $category->name }}
                        </h3>
                        <p class="text-gray-500 text-sm mb-3">
                            {{ $category->created_at ? $category->created_at->format('d M Y') : '-' }}
                        </p>
                        <p class="text-gray-700 mb-4 min-h-[50px]">
                            {{ $category->description ?? 'Tidak ada deskripsi' }}
                        </p>
                    </div>

                    <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                        <a href="{{ route('categories.show', $category->id) }}" 
                           class="text-blue-600 hover:text-blue-800 font-medium transition">
                            👀 Lihat Produk
                        </a>
                        <div class="flex gap-2">
                            <a href="{{ route('categories.edit', $category->id) }}" 
                               class="bg-yellow-500 text-white px-3 py-1 rounded-lg hover:bg-yellow-600 transition">
                                ✏️ Edit
                            </a>
                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" 
                                  onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="bg-red-500 text-white px-3 py-1 rounded-lg hover:bg-red-600 transition">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- 📄 Pagination --}}
        <div class="mt-8">
            {{ $categories->links() }}
        </div>

    @else
        <div class="bg-yellow-50 border-l-4 border-yellow-400 text-yellow-800 p-4 rounded-lg shadow-sm">
            Belum ada kategori ☕
            <a href="{{ route('categories.create') }}" class="underline text-amber-700">Tambah kategori sekarang</a>
        </div>
    @endif
</div>
@endsection
