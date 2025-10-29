@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[url('https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=1600&q=80')] bg-cover bg-center">
    {{-- Overlay hitam biar teks tetap jelas --}}
    <div class="bg-black bg-opacity-60 min-h-screen py-10">
        <div class="container mx-auto px-6">

            {{-- Bagian Judul Dashboard --}}
            <h1 class="text-4xl font-bold text-amber-400 mb-8 flex items-center">
                📊 Dashboard
            </h1>

            {{-- Statistik Utama --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
                <div class="bg-white bg-opacity-90 rounded-2xl shadow-lg p-6 text-center">
                    <h2 class="text-lg font-semibold text-gray-700">Total Kategori</h2>
                    <p class="text-3xl font-bold text-amber-700 mt-2">{{ $totalCategories }}</p>
                    <a href="{{ route('categories.index') }}" class="mt-4 inline-block bg-amber-500 text-white px-4 py-2 rounded-lg hover:bg-amber-600 transition">
                        Lihat Kategori
                    </a>
                </div>

                <div class="bg-white bg-opacity-90 rounded-2xl shadow-lg p-6 text-center">
                    <h2 class="text-lg font-semibold text-gray-700">Total Produk</h2>
                    <p class="text-3xl font-bold text-amber-700 mt-2">{{ $totalProducts }}</p>
                    <a href="{{ route('products.index') }}" class="mt-4 inline-block bg-amber-500 text-white px-4 py-2 rounded-lg hover:bg-amber-600 transition">
                        Lihat Produk
                    </a>
                </div>

                <div class="bg-white bg-opacity-90 rounded-2xl shadow-lg p-6 text-center">
                    <h2 class="text-lg font-semibold text-gray-700">Total Pesanan</h2>
                    <p class="text-3xl font-bold text-amber-700 mt-2">{{ $totalOrders }}</p>
                    <a href="{{ route('orders.index') }}" class="mt-4 inline-block bg-amber-500 text-white px-4 py-2 rounded-lg hover:bg-amber-600 transition">
                        Lihat Pesanan
                    </a>
                </div>
            </div>

            {{-- Pesanan Terbaru --}}
            <div class="bg-white bg-opacity-95 rounded-2xl shadow-lg overflow-hidden">
                <div class="bg-amber-700 text-white px-6 py-3 font-semibold">
                    ☕ Pesanan Terbaru
                </div>
                <div class="divide-y divide-gray-200">
                    @foreach($recentOrders as $order)
                        <div class="px-6 py-4 flex justify-between items-center">
                            <div>
                                <p class="font-semibold text-gray-800">{{ $order->customer_name }}</p>
                                <p class="text-sm text-gray-500">{{ $order->created_at->format('d M Y') }}</p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-sm font-medium 
                                {{ $order->status == 'completed' ? 'bg-green-100 text-green-700' : ($order->status == 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
