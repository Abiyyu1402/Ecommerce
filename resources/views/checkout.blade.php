@extends('layouts.app')

@section('content')
<div class="bg-white min-h-screen p-4">
    <div class="max-w-md mx-auto">
        <!-- Header -->
        <div class="flex items-center mb-4">
            <a href="{{ route('product.show', $product['id']) }}" class="mr-3 text-gray-700">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <h1 class="text-lg font-semibold">Checkout</h1>
        </div>

        <!-- Address card -->
        <div class="border rounded-xl p-4 mb-4 shadow-sm">
            <div class="flex justify-between items-start">
                <div class="flex items-start">
                    <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-map-marker-alt text-gray-600"></i>
                    </div>
                    <div>
                        <div class="font-semibold">Alamat</div>
                        <div class="text-sm text-gray-500">Gabriela (+62) 881 9083 8364</div>
                        <div class="text-sm text-gray-500">Ayana Resort Bali</div>
                    </div>
                </div>
                <div class="text-gray-400">
                    <i class="fas fa-chevron-right"></i>
                </div>
            </div>
        </div>

        <!-- Shipping options -->
        <div class="mb-4">
            <div class="flex justify-between items-center mb-2">
                <div class="text-sm text-gray-700 font-medium">Pilihan Pengiriman</div>
                <a href="#" class="text-sm text-teal-600">Lihat Selengkapnya &gt;</a>
            </div>

            <label class="block border rounded-lg p-3 mb-2">
                <div class="flex items-center">
                    <input type="radio" name="shipping" value="regular" checked class="mr-3">
                    <div>
                        <div class="font-medium">Pengiriman Regular</div>
                        <div class="text-sm text-green-600">1 - 4 Hari</div>
                    </div>
                </div>
            </label>
        </div>

        <!-- Product box -->
        <div class="border rounded-lg p-3 mb-4 flex items-center">
            @if($product['image'] && file_exists(public_path($product['image'])))
                <img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}" class="w-20 h-20 object-cover rounded mr-3">
            @else
                <div class="w-20 h-20 bg-gray-200 rounded mr-3 flex items-center justify-center">
                    <i class="fas fa-image text-gray-400"></i>
                </div>
            @endif
            <div class="flex-1">
                <div class="text-sm font-medium">{{ $product['name'] }}</div>
                <div class="text-xs text-gray-500">Man's Shoes</div>
            </div>
            <div class="text-right">
                <div class="text-red-600 font-semibold">Rp {{ number_format($product['price'],0,',','.') }}</div>
                <div class="text-sm text-gray-600">1</div>
            </div>
        </div>

        <!-- Payment method -->
        <div class="border rounded-lg p-3 mb-4">
            <div class="flex items-center justify-between">
                <div class="font-medium">Metode Pembayaran</div>
                <select class="ml-3 text-sm border rounded px-2 py-1">
                    <option>Credit/Debit Card</option>
                    <option>Bank Transfer</option>
                    <option>COD</option>
                </select>
            </div>
        </div>

        <!-- Summary -->
        <div class="border rounded-lg p-3 mb-4 bg-gray-50">
            <div class="text-sm text-gray-700 mb-2">Total Pembayaran</div>
            <div class="bg-white border rounded p-3">
                <div class="flex justify-between text-sm mb-1">
                    <span>Subtotal (1 Product)</span>
                    <span>Rp {{ number_format($product['price'],0,',','.') }}</span>
                </div>
                <div class="flex justify-between text-sm mb-1">
                    <span>Delivery</span>
                    <span class="text-gray-500">Rp. 30.000</span>
                </div>
                <div class="flex justify-between text-sm mb-2">
                    <span>Service Fees</span>
                    <span class="text-gray-500">Rp. 3.000</span>
                </div>
                <div class="flex justify-between font-semibold text-base">
                    <span>Total</span>
                    @php $total = $product['price'] + 30000 + 3000; @endphp
                    <span>Rp {{ number_format($total,0,',','.') }}</span>
                </div>
            </div>
        </div>

        <!-- Order button -->
        <form action="{{ route('checkout.process') }}" method="POST">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product['id'] }}">
            <input type="hidden" name="quantity" value="1">
            <button type="submit" class="w-full bg-black text-white py-3 rounded-lg font-semibold">Order now</button>
        </form>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-8">
    <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8">
        <h2 class="text-2xl font-bold mb-6 text-center">Checkout</h2>
        <div class="flex items-center mb-6">
            @if($product['image'] && file_exists(public_path($product['image'])))
                <img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}" class="w-20 h-20 object-cover rounded-lg mr-4 border">
            @else
                <div class="w-20 h-20 bg-gray-200 rounded-lg mr-4 border flex items-center justify-center">
                    <i class="fas fa-image text-gray-400"></i>
                </div>
            @endif
            <div>
                <div class="font-semibold text-lg mb-1">{{ $product['name'] }}</div>
                <div class="text-xs text-gray-500 mb-1">{{ $product['gender'] === 'man' ? "Man's Shoes" : "Women's Shoes" }}</div>
                <div class="text-sm text-gray-700">IDN. {{ number_format($product['price'], 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="mb-6">
            <div class="flex justify-between items-center">
                <span class="text-gray-700">Jumlah Pesanan:</span>
                <span class="font-semibold">1</span>
            </div>
            <div class="flex justify-between items-center mt-2">
                <span class="text-gray-700">Total Pembayaran:</span>
                <span class="font-semibold">Rp {{ number_format($product['price'], 0, ',', '.') }}</span>
            </div>
        </div>
        <form>
            <button type="submit" class="w-full bg-black text-white py-2 rounded-lg font-semibold hover:bg-gray-800 transition">Bayar Sekarang</button>
        </form>
    </div>
</div>
@endsection
