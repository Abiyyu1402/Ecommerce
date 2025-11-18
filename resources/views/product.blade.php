@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4">
    <div class="bg-white rounded-lg shadow p-6 flex flex-col md:flex-row gap-6">
        <div class="md:w-1/2">
            @if($product['image'] && file_exists(public_path($product['image'])))
                <img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}" class="w-full h-auto rounded-lg object-cover">
            @else
                <div class="w-full h-96 bg-gray-200 rounded-lg flex items-center justify-center">
                    <i class="fas fa-image text-gray-400 text-5xl"></i>
                </div>
            @endif
        </div>
        <div class="md:w-1/2">
            <h1 class="text-2xl font-bold mb-2">{{ $product['name'] }}</h1>
            <p class="text-sm text-gray-500 mb-4">{{ $product['category'] ?? 'Product' }} @if(isset($product['gender'])) &middot; {{ $product['gender'] === 'man' ? "Men" : "Women" }}@endif</p>
            <div class="text-xl font-semibold mb-4">Rp {{ number_format($product['price'], 0, ',', '.') }}</div>
            <p class="text-gray-700 mb-4">{{ $product['description'] ?? 'Deskripsi produk belum tersedia.' }}</p>

            <!-- Size selection -->
            @if(!empty($product['sizes']) && is_array($product['sizes']))
            <div class="mb-4">
                <label class="block text-sm text-gray-700 mb-2">Pilih Size</label>
                <div class="flex flex-wrap gap-2">
                    @foreach($product['sizes'] as $size)
                        <label class="inline-flex items-center px-3 py-1 border rounded-md cursor-pointer">
                            <input type="radio" name="size" value="{{ $size }}" class="mr-2" {{ $loop->first ? 'checked' : '' }}>
                            <span class="text-sm">{{ $size }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="flex items-center gap-3">
                <form action="{{ route('cart.add') }}" method="POST" class="flex items-center gap-3">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product['id'] }}">
                    @if(!empty($product['sizes']) && is_array($product['sizes']))
                        <!-- include a default size input that will be overridden by JS when user selects -->
                        <input type="hidden" name="size" value="{{ $product['sizes'][0] }}">
                    @endif
                    <button type="submit" class="bg-black text-white px-4 py-2 rounded-lg">Add to cart</button>
                </form>

                <a href="{{ route('checkout', ['id' => $product['id']]) }}" class="ml-auto bg-green-600 text-white px-4 py-2 rounded-lg">Checkout</a>
            </div>
            
            <script>
                // Keep the hidden size field in sync with the selected radio buttons
                (function(){
                    const radios = document.querySelectorAll('input[name="size"]');
                    const hidden = document.querySelector('form input[type="hidden"][name="size"]');
                    if(!radios.length || !hidden) return;
                    radios.forEach(r => r.addEventListener('change', function(){ hidden.value = this.value; }));
                })();
            </script>
        </div>
    </div>
</div>
@endsection
