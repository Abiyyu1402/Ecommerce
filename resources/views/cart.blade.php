@extends('layouts.app')

@section('content')
<div class="bg-white min-h-screen flex flex-col">
    <!-- Header -->
    <div class="flex items-center px-4 py-3 border-b">
        @php $backToProduct = session('back_to_product'); @endphp
        <a id="cart-back-button" href="{{ $backToProduct ? route('product.show', $backToProduct) : url()->previous() }}" class="mr-2 text-gray-700">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <span class="font-semibold text-lg">Keranjang</span>
    </div>

    <!-- Success Message -->
    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-2 mb-4">
        {{ session('success') }}
    </div>
    @endif

    <!-- Cart Items -->
    <div class="flex flex-col items-center py-4">
        <div class="w-full max-w-md">
            @forelse($cart as $key => $item)
                <div class="flex items-center border rounded-lg p-3 mb-4 bg-white hover:bg-gray-50 transition">
                    @if($item['image'] && file_exists(public_path($item['image'])))
                        <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}" class="w-20 h-20 object-cover rounded-md mr-3">
                    @else
                        <div class="w-20 h-20 bg-gray-200 rounded-md mr-3 flex items-center justify-center">
                            <i class="fas fa-image text-gray-400"></i>
                        </div>
                    @endif
                    <div class="flex-1">
                        <div class="font-semibold text-base">{{ $item['name'] }}</div>
                        <div class="text-xs text-gray-500">Size: {{ $item['size'] }}</div>
                        <div class="text-sm text-gray-700 mt-1">Rp {{ number_format($item['price'], 0, ',', '.') }}</div>
                    </div>
                    <div class="flex flex-col items-center ml-3">
                        <div class="flex items-center space-x-2">
                            <form action="{{ route('cart.remove', ['key' => $key]) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2 py-1 rounded-full border text-gray-700">-</button>
                            </form>
                            <span class="font-semibold">{{ $item['quantity'] }}</span>
                            <form action="{{ route('cart.add') }}" method="POST" style="display:inline;">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $item['id'] }}">
                                <input type="hidden" name="size" value="{{ $item['size'] }}">
                                <button type="submit" class="px-2 py-1 rounded-full border text-gray-700">+</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <!-- Empty Cart Message -->
                <div class="w-full max-w-md bg-gray-50 rounded-lg flex flex-col items-center py-8 mt-2">
                    <i class="fas fa-shopping-bag text-4xl text-gray-400 mb-2"></i>
                    <div class="text-gray-500 text-base">Tidak ada item di dalam keranjang</div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Order Summary -->
    <div class="mt-auto w-full max-w-md mx-auto pb-6">
        <div class="border-t pt-4">
            <div class="flex justify-between mb-2">
                <span class="text-gray-700">Jumlah Pesanan:</span>
                <span class="font-semibold">{{ count($cart) }}</span>
            </div>
            <div class="flex justify-between mb-4">
                <span class="text-gray-700">Total Pembayaran:</span>
                <span class="font-semibold">Rp {{ number_format(collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']), 0, ',', '.') }}</span>
            </div>
            @if(count($cart) > 0)
            <form action="{{ route('checkout.process') }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-black text-white py-2 rounded-lg font-semibold hover:bg-gray-800 transition">Checkout</button>
            </form>
            @else
            <button disabled class="w-full bg-gray-300 text-gray-700 py-2 rounded-lg font-semibold">Checkout</button>
            @endif
        </div>
    </div>
    <script>
        (function(){
            const btn = document.getElementById('cart-back-button');
            if (!btn) return;

            btn.addEventListener('click', function(e){
                try {
                    // If there's a referrer and it's not this page, let the link work.
                    // If the link already points to a product detail (server-side session), let the anchor navigate.
                    var href = btn.getAttribute('href') || '';
                    if (href.indexOf('/product/') !== -1) {
                        return; // let the browser follow the product detail link
                    }

                    if (document.referrer && document.referrer !== window.location.href) {
                        return; // default anchor navigation
                    }

                    // If history has entries, go back one step
                    if (window.history.length > 1) {
                        e.preventDefault();
                        window.history.back();
                        return;
                    }

                    // Fallback: redirect to home route
                    e.preventDefault();
                    window.location.href = "{{ route('home') }}";
                } catch (err) {
                    // On any error fall back to home
                    window.location.href = "{{ route('home') }}";
                }
            }, { passive: true });
        })();
    </script>
</div>
@endsection
