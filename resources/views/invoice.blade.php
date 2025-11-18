@extends('layouts.app')

@section('content')
<div class="bg-white min-h-screen p-4">
    <div class="max-w-3xl mx-auto">
        <!-- Success Banner -->
        <div class="flex flex-col items-center justify-center mb-6">
            <div class="w-16 h-16 flex items-center justify-center rounded-full bg-green-100 mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
            </div>
            <div class="text-green-700 font-bold text-lg">Pesanan berhasil</div>
        </div>
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-xl font-semibold">Invoice</h1>
            <div>
                <button onclick="window.print()" class="bg-black text-white px-3 py-2 rounded">Print</button>
                <a href="{{ route('home') }}" class="ml-2 text-sm text-gray-600">Back to shop</a>
            </div>
        </div>

        <div class="border rounded-lg p-4 mb-4">
            <div class="flex justify-between mb-2">
                <div>
                    <div class="text-sm text-gray-600">Order ID</div>
                    <div class="font-medium">{{ $order['id'] }}</div>
                </div>
                <div class="text-right">
                    <div class="text-sm text-gray-600">Created</div>
                    <div class="font-medium">{{ $order['created_at'] }}</div>
                </div>
            </div>

            <div class="mt-3 grid grid-cols-2 gap-4 text-sm text-gray-700">
                <div>
                    <div class="font-semibold">Billing Address</div>
                    <div class="text-gray-600">Gabriela</div>
                    <div class="text-gray-600">Ayana Resort Bali</div>
                    <div class="text-gray-600">(+62) 881 9083 8364</div>
                </div>
                <div>
                    <div class="font-semibold">Payment</div>
                    <div class="text-gray-600">Credit/Debit Card</div>
                </div>
            </div>
        </div>

        <div class="border rounded-lg p-4 mb-4">
            <div class="font-semibold mb-3">Items</div>
            @foreach($order['items'] as $key => $item)
                <div class="flex items-center justify-between py-2 border-b">
                    <div class="flex items-center">
                        @if($item['image'] && file_exists(public_path($item['image'])))
                            <img src="{{ asset($item['image']) }}" class="w-16 h-16 object-cover rounded mr-3" alt="{{ $item['name'] }}">
                        @else
                            <div class="w-16 h-16 bg-gray-200 rounded mr-3 flex items-center justify-center">
                                <i class="fas fa-image text-gray-400"></i>
                            </div>
                        @endif
                        <div>
                            <div class="font-medium">{{ $item['name'] }}</div>
                            <div class="text-sm text-gray-600">Size: {{ $item['size'] ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="font-medium">Rp {{ number_format($item['price'] * $item['quantity'],0,',','.') }}</div>
                        <div class="text-sm text-gray-600">Qty: {{ $item['quantity'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="border rounded-lg p-4 mb-4 bg-gray-50">
            <div class="flex justify-between mb-2 text-sm">
                <span>Subtotal</span>
                <span>Rp {{ number_format(collect($order['items'])->sum(fn($i) => $i['price'] * $i['quantity']),0,',','.') }}</span>
            </div>
            <div class="flex justify-between mb-2 text-sm">
                <span>Delivery</span>
                <span>Rp 30.000</span>
            </div>
            <div class="flex justify-between mb-2 text-sm">
                <span>Service Fees</span>
                <span>Rp 3.000</span>
            </div>
            <div class="flex justify-between font-semibold text-lg">
                <span>Total</span>
                <span>Rp {{ number_format($order['total'],0,',','.') }}</span>
            </div>
        </div>

        <div class="text-right">
            <a href="{{ route('home') }}" class="inline-block bg-gray-100 text-gray-700 px-4 py-2 rounded">Continue shopping</a>
        </div>
    </div>
</div>

@endsection
