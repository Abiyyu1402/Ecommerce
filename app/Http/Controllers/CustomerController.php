<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;

class CustomerController extends Controller
{
    /**
     * Show customer order history
     */
    public function orderHistory(Request $request)
    {
        $user = auth()->user();
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silahkan login terlebih dahulu');
        }

        // Get all orders for this user
        $orders = Order::where('customer_email', $user->email)
                        ->orWhere('user_id', $user->id)
                        ->with('orderItems')
                        ->latest()
                        ->paginate(10);

        return view('customer.order-history', compact('orders'));
    }

    /**
     * Show single order detail
     */
    public function orderDetail(Order $order)
    {
        $user = auth()->user();
        
        if (!$user) {
            return redirect()->route('login');
        }

        // Check if this order belongs to the user
        if ($order->user_id !== $user->id && $order->customer_email !== $user->email) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini');
        }

        $order->load('orderItems');

        return view('customer.order-detail', compact('order'));
    }

    /**
     * Show available products
     */
    public function products()
    {
        // Get active products from database
        $products = Product::where('is_active', true)
                           ->get(['id', 'name', 'price', 'image', 'category', 'description', 'stock'])
                           ->toArray();

        return view('customer.products', compact('products'));
    }

    /**
     * Show product detail
     */
    public function productDetail(Product $product)
    {
        if (!$product->is_active) {
            abort(404, 'Produk tidak tersedia');
        }

        return view('customer.product-detail', compact('product'));
    }
}
