@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">
    <h1 class="text-3xl font-bold text-amber-800 mb-6 flex items-center gap-2">
        📦 Detail Pesanan
    </h1>

    <a href="{{ route('orders.index') }}" class="inline-block mb-6 text-gray-600 hover:text-amber-700 transition">
        ← Kembali ke Daftar Pesanan
    </a>

    <div class="grid md:grid-cols-2 gap-6">
        {{-- Informasi Pelanggan --}}
        <div class="bg-white shadow-lg rounded-xl p-6">
            <h2 class="text-xl font-semibold text-amber-800 mb-3">👤 Informasi Pelanggan</h2>
            <p><span class="font-medium text-gray-700">Nama:</span> {{ $order->customer_name }}</p>
            <p><span class="font-medium text-gray-700">Email:</span> {{ $order->customer_email ?? '—' }}</p>
            <p><span class="font-medium text-gray-700">Status:</span> 
                <span class="px-3 py-1 rounded-full text-sm 
                    @if($order->status == 'completed') bg-green-100 text-green-700
                    @elseif($order->status == 'pending') bg-yellow-100 text-yellow-700
                    @else bg-red-100 text-red-700 @endif">
                    {{ ucfirst($order->status) }}
                </span>
            </p>
            <p><span class="font-medium text-gray-700">Total Harga:</span> 
                <span class="text-amber-700 font-bold">Rp{{ number_format($order->total_price, 0, ',', '.') }}</span>
            </p>
        </div>

        {{-- Produk Dipesan --}}
        <div class="bg-white shadow-lg rounded-xl p-6">
            <h2 class="text-xl font-semibold text-amber-800 mb-3">☕ Produk Dipesan</h2>

            @if ($order->products->count() > 0)
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-amber-100">
                            <th class="py-2 px-3">Produk</th>
                            <th class="py-2 px-3 text-center">Jumlah</th>
                            <th class="py-2 px-3 text-right">Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->products as $product)
                            <tr class="border-b">
                                <td class="py-2 px-3">{{ $product->name }}</td>
                                <td class="py-2 px-3 text-center">{{ $product->pivot->quantity }}</td>
                                <td class="py-2 px-3 text-right">
                                    Rp{{ number_format($product->pivot->price * $product->pivot->quantity, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-gray-500 italic">Tidak ada produk dalam pesanan ini.</p>
            @endif
        </div>
    </div>
</div>
@endsection
