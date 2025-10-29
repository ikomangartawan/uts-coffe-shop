@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">
    <h1 class="text-3xl font-bold text-amber-800 mb-6 flex items-center gap-2">
        ➕ Tambah Kategori
    </h1>

    <div class="bg-white shadow-md rounded-xl p-6">
        <form action="{{ route('categories.store') }}" method="POST" class="space-y-6">
            @csrf

            {{-- Nama Kategori --}}
            <div>
                <label class="block font-semibold text-gray-700 mb-2">Nama Kategori</label>
                <input type="text" name="name" value="{{ old('name') }}" 
                       class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:ring-2 focus:ring-amber-400 focus:outline-none" 
                       placeholder="Contoh: Minuman, Makanan, Snack" required>
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div>
                <label class="block font-semibold text-gray-700 mb-2">Deskripsi (Opsional)</label>
                <textarea name="description" rows="3"
                          class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:ring-2 focus:ring-amber-400 focus:outline-none"
                          placeholder="Tuliskan deskripsi kategori...">{{ old('description') }}</textarea>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex justify-between mt-6">
                <a href="{{ route('categories.index') }}" 
                   class="bg-gray-200 text-gray-700 px-5 py-2 rounded-lg hover:bg-gray-300 transition">
                    ← Kembali
                </a>
                <button type="submit" 
                        class="bg-amber-700 text-white px-6 py-2 rounded-lg hover:bg-amber-800 transition">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
