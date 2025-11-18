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

    <!-- Hero Section (kept minimal for kids page) -->
    <div class="relative">
        <div class="w-full h-[240px] bg-gray-100 flex items-center justify-center">
            <h2 class="text-3xl font-bold">KIDS COLLECTION</h2>
        </div>
    </div>

    <!-- Categories Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
        <!-- Categories Navigation -->
        <div class="flex justify-center space-x-4 mb-8">
            <a href="{{ route('home') }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-full hover:bg-gray-300">ALL</a>
            <a href="{{ route('man') }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-full hover:bg-gray-300">MAN</a>
            <a href="{{ route('women') }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-full hover:bg-gray-300">WOMEN</a>
            <a href="{{ route('kids') }}" class="px-6 py-2 bg-black text-white rounded-full">KIDS</a>
        </div>

        <!-- Products Grid -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @forelse($products as $product)
            <a href="{{ route('product.show', ['id' => $product['id']]) }}" class="group block">
                <div class="aspect-w-1 aspect-h-1 bg-gray-200 rounded-lg overflow-hidden">
                    @if($product['image'] && file_exists(public_path($product['image'])))
                        <img src="{{ asset($product['image']) }}" 
                             alt="{{ $product['name'] }}" 
                             class="w-full h-full object-cover object-center group-hover:opacity-75">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-gray-300">
                            <i class="fas fa-image text-gray-500 text-3xl"></i>
                        </div>
                    @endif
                </div>
                <div class="mt-4">
                    <h3 class="text-sm text-gray-700">{{ $product['name'] }}</h3>
                    <p class="mt-1 text-sm font-medium text-gray-900">Rp {{ number_format($product['price'], 0, ',', '.') }}</p>
                </div>
            </a>
            @empty
                <div class="col-span-full text-center py-12">
                    <i class="fas fa-inbox text-gray-400 text-4xl mb-4 block"></i>
                    <p class="text-gray-500 text-lg">Tidak ada produk anak-anak yang tersedia</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
