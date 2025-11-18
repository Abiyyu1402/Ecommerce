@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Detail Pesanan #{{ $order->id }}</h1>
        <a href="{{ route('customer.orders') }}" class="text-gray-600 hover:text-gray-900">← Kembali ke Riwayat</a>
    </div>

    <!-- Order Information -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <!-- Customer Info -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold mb-4">Informasi Pelanggan</h2>
            <div class="space-y-2">
                <p><strong>Nama:</strong> {{ $order->customer_name }}</p>
                <p><strong>Email:</strong> {{ $order->customer_email }}</p>
                <p><strong>Telepon:</strong> {{ $order->customer_phone ?: '-' }}</p>
                <p><strong>Alamat Pengiriman:</strong> {{ $order->shipping_address }}</p>
            </div>
        </div>

        <!-- Order Status -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold mb-4">Informasi Pesanan</h2>
            <div class="space-y-2">
                <p><strong>ID Pesanan:</strong> #{{ $order->id }}</p>
                <p><strong>Tanggal Pemesanan:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
                <p><strong>Status Pesanan:</strong> 
                    <span class="px-3 py-1 rounded-full text-sm font-semibold
                        @if($order->status === 'completed') bg-green-100 text-green-800
                        @elseif($order->status === 'processing') bg-blue-100 text-blue-800
                        @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                        @else bg-yellow-100 text-yellow-800
                        @endif
                    ">
                        {{ ucfirst($order->status) }}
                    </span>
                </p>
                <p><strong>Total Pembayaran:</strong> <span class="text-lg font-bold text-green-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span></p>
            </div>
        </div>
    </div>

    <!-- Order Items -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-lg font-bold mb-4">Produk yang Dipesan</h2>
        <table class="w-full">
            <thead class="border-b">
                <tr>
                    <th class="text-left py-2">Nama Produk</th>
                    <th class="text-left py-2">Harga</th>
                    <th class="text-left py-2">Kuantitas</th>
                    <th class="text-right py-2">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->orderItems as $item)
                <tr class="border-b">
                    <td class="py-2">{{ $item->product_name }}</td>
                    <td class="py-2">Rp {{ number_format($item->product_price, 0, ',', '.') }}</td>
                    <td class="py-2">{{ $item->quantity }}</td>
                    <td class="text-right py-2 font-medium">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4 text-right">
            <p class="text-lg"><strong>Total:</strong> <span class="text-green-600 font-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span></p>
        </div>
    </div>

    <!-- Order Notes -->
    @if($order->notes)
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
        <h2 class="text-lg font-bold mb-4">Catatan Pesanan</h2>
        <p class="text-gray-700">{{ $order->notes }}</p>
    </div>
    @endif

    <!-- Status Timeline -->
    <div class="bg-white rounded-lg shadow p-6 mt-6">
        <h2 class="text-lg font-bold mb-4">Status Timeline</h2>
        <div class="space-y-4">
            <div class="flex items-center">
                <div class="w-4 h-4 bg-green-500 rounded-full {{ $order->status === 'pending' ? 'ring-2 ring-green-300' : '' }}"></div>
                <span class="ml-4 text-gray-700">Pesanan Diterima <span class="text-sm text-gray-500">({{ $order->created_at->format('d M Y') }})</span></span>
            </div>
            <div class="flex items-center">
                <div class="w-4 h-4 rounded-full {{ in_array($order->status, ['processing', 'completed']) ? 'bg-green-500' : 'bg-gray-300' }}"></div>
                <span class="ml-4 text-gray-700">Sedang Diproses</span>
            </div>
            <div class="flex items-center">
                <div class="w-4 h-4 rounded-full {{ $order->status === 'completed' ? 'bg-green-500' : 'bg-gray-300' }}"></div>
                <span class="ml-4 text-gray-700">Pesanan Dikirim</span>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="mt-8 flex gap-4">
        <a href="{{ route('customer.orders') }}" class="bg-gray-600 text-white px-6 py-2 rounded hover:bg-gray-700">
            Kembali ke Riwayat
        </a>
        <a href="{{ route('home') }}" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
            Lanjut Belanja
        </a>
    </div>
</div>
@endsection
