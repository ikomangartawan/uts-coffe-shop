@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">
    <h1 class="text-3xl font-bold text-amber-800 mb-6 flex items-center gap-2">
        🧾 Daftar Pesanan
    </h1>

    <div class="flex justify-between items-center mb-6">
        <div class="flex gap-3">
            <a href="{{ route('dashboard') }}" 
               class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
                ← Kembali ke Dashboard
            </a>
            <a href="{{ route('orders.create') }}" 
               class="bg-amber-700 text-white px-4 py-2 rounded-lg hover:bg-amber-800 transition">
                + Tambah Pesanan
            </a>
        </div>

        {{-- 🔍 Pencarian --}}
        <form method="GET" action="{{ route('orders.index') }}" class="flex gap-2">
            <input type="text" name="search" placeholder="Cari nama pelanggan, status, atau produk..." 
                value="{{ request('search') }}"
                class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-400 w-64">
            <button type="submit" 
                class="bg-amber-600 text-white px-4 py-2 rounded-lg hover:bg-amber-700 transition">
                Cari
            </button>
            <a href="{{ route('orders.index') }}" 
               class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition">
               Reset
            </a>
        </form>
    </div>

    @if ($orders->count() > 0)
        <div class="overflow-x-auto shadow-lg rounded-xl bg-white">
            <table class="min-w-full text-center border-collapse">
                <thead class="bg-amber-700 text-white text-sm uppercase">
                    <tr>
                        <th class="py-3 px-4">ID</th>
                        <th class="py-3 px-4">Nama Pelanggan</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Total Harga</th>
                        <th class="py-3 px-4">Produk</th>
                        <th class="py-3 px-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr class="border-b hover:bg-amber-50 transition">
                            <td class="py-3 px-4 font-semibold text-gray-700">{{ $order->id }}</td>
                            <td class="py-3 px-4">{{ $order->customer_name }}</td>
                            <td class="py-3 px-4">
                                <span class="px-3 py-1 rounded-full text-sm 
                                    @if($order->status == 'completed') bg-green-100 text-green-700
                                    @elseif($order->status == 'pending') bg-yellow-100 text-yellow-700
                                    @else bg-red-100 text-red-700 @endif">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-gray-800">
                                Rp{{ number_format($order->total_price, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-gray-600">
                                @if($order->products->count() > 0)
                                    {{ $order->products->pluck('name')->join(', ') }}
                                @else
                                    <em class="text-gray-400">Tidak ada produk</em>
                                @endif
                            </td>
                            <td class="py-3 px-4 flex justify-center gap-2">
                                <a href="{{ route('orders.show', $order->id) }}" 
                                   class="bg-blue-500 text-white px-3 py-1 rounded-lg hover:bg-blue-600 transition">
                                    Lihat
                                </a>
                                <a href="{{ route('orders.edit', $order->id) }}" 
                                   class="bg-yellow-500 text-white px-3 py-1 rounded-lg hover:bg-yellow-600 transition">
                                    Edit
                                </a>
                                <form action="{{ route('orders.destroy', $order->id) }}" method="POST" 
                                      onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="bg-red-500 text-white px-3 py-1 rounded-lg hover:bg-red-600 transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- 🔢 Pagination --}}
        <div class="mt-8 flex justify-center">
            {{ $orders->links() }}
        </div>
    @else
        <div class="bg-yellow-50 border-l-4 border-yellow-400 text-yellow-800 p-4 rounded-lg shadow-sm">
            Belum ada pesanan.
        </div>
    @endif
</div>
@endsection
