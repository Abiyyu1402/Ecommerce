@extends('layouts.app')

@section('content')
    <!-- Top Navigation Buttons -->
    <div class="bg-gray-100 py-3">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-start items-center">
            <div class="relative">
                <input type="text" 
                       placeholder="Search products" 
                       class="w-64 py-1.5 px-3 pr-8 text-sm rounded-full border-none bg-white focus:outline-none focus:ring-2 focus:ring-gray-200">
                <div class="absolute right-2.5 top-1/2 transform -translate-y-1/2">
                    <i class="fas fa-search text-gray-400 text-sm"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Hero Section -->
    <div class="relative">
        <div class="w-full h-[400px] bg-gray-200">
            <img src="images/A.png" 
                 alt="Adidas" 
                 class="w-full h-full object-cover">
        </div>
        <div class="absolute inset-0 flex items-center justify-center">
            <div class="text-center text-white">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">ADIDAS</h1>
                <p class="text-xl mb-6">FASHION-FORWARD SHOES WITH ARCHIVE-INSPIRED STYLE</p>
                <button class="bg-white text-black px-8 py-3 rounded-full font-medium hover:bg-gray-100">
                    SHOP NOW
                </button>
            </div>
        </div>
    </div>

    <!-- Categories Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12">
        <!-- Categories Navigation -->
        <div class="flex justify-center space-x-4 mb-8">
            <a href="{{ route('home') }}" class="px-6 py-2 bg-black text-white rounded-full">ALL</a>
            <a href="{{ route('man') }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-full hover:bg-gray-300">MAN</a>
            <a href="{{ route('women') }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-full hover:bg-gray-300">WOMEN</a>
            <a href="#" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-full hover:bg-gray-300">KIDS</a>
        </div>

        <!-- Products Count Info -->
        @if(count($products) > 0)
            <div class="mb-4 p-3 bg-blue-50 border border-blue-200 rounded text-blue-700">
                <strong>Menampilkan {{ count($products) }} produk</strong> 
                @if(count($products) > 8)
                    ({{ count($products) - 8 }} produk baru ditambahkan admin)
                @endif
            </div>
        @endif

        <!-- Products Grid -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @forelse($products as $product)
            <a href="{{ route('product.show', ['id' => $product['id']]) }}" class="group block">
                <div class="aspect-w-1 aspect-h-1 bg-gray-200 rounded-lg overflow-hidden relative">
                    @if($product['image'])
                        <img src="{{ file_exists(public_path('images/' . $product['image'])) 
                            ? asset('images/' . $product['image']) 
                            : asset('images/default-product.png') }}" 
                             alt="{{ $product['name'] }}" 
                             class="w-full h-full object-cover object-center group-hover:opacity-75">
                    @else
                        <div class="w-full h-48 bg-gray-300 flex items-center justify-center">
                            <span class="text-gray-600">No Image</span>
                        </div>
                    @endif
                </div>
                <div class="mt-4">
                    <h3 class="text-sm text-gray-700">{{ $product['name'] }}</h3>
                    <p class="mt-1 text-sm font-medium text-gray-900">Rp {{ number_format($product['price'], 0, ',', '.') }}</p>
                    @if(isset($product['category']))
                        <p class="mt-1 text-xs text-gray-500">{{ ucfirst($product['category']) }}</p>
                    @endif
                </div>
            </a>
            @empty
            <div class="col-span-full py-12 text-center">
                <p class="text-gray-500 text-lg">Belum ada produk tersedia</p>
            </div>
            @endforelse
        </div>
    </div>
@endsection
