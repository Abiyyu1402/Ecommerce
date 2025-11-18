<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AdminController extends Controller
{
    // Dashboard
    public function dashboard(): View
    {
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalUsers = User::count();
        $totalRevenue = Order::where('status', 'completed')->sum('total_price');
        $recentOrders = Order::latest()->limit(5)->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalOrders',
            'totalUsers',
            'totalRevenue',
            'recentOrders'
        ));
    }

    // Products
    public function products(): View
    {
        $products = Product::paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function createProduct(): View
    {
        return view('admin.products.create');
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category' => 'nullable|string',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image'] = 'storage/' . $imagePath;
        }

        Product::create($validated);

        return redirect()->route('admin.products')->with('success', 'Produk berhasil ditambahkan');
    }

    public function editProduct(Product $product): View
    {
        return view('admin.products.edit', compact('product'));
    }

    public function updateProduct(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category' => 'nullable|string',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image'] = 'storage/' . $imagePath;
        }

        $product->update($validated);

        return redirect()->route('admin.products')->with('success', 'Produk berhasil diperbarui');
    }

    public function deleteProduct(Product $product): RedirectResponse
    {
        $product->delete();
        return redirect()->route('admin.products')->with('success', 'Produk berhasil dihapus');
    }

    // Orders
    public function orders(): View
    {
        $orders = Order::with('orderItems')->latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    public function showOrder(Order $order): View
    {
        $order->load('orderItems');
        return view('admin.orders.show', compact('order'));
    }

    public function updateOrderStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
            'notes' => 'nullable|string',
        ]);

        $order->update($validated);

        return redirect()->route('admin.orders.show', $order)->with('success', 'Status pesanan berhasil diperbarui');
    }

    public function deleteOrder(Order $order): RedirectResponse
    {
        $order->delete();
        return redirect()->route('admin.orders')->with('success', 'Pesanan berhasil dihapus');
    }

    // Users
    public function users(): View
    {
        $users = User::paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function makeAdmin(User $user): RedirectResponse
    {
        $user->update(['is_admin' => true]);
        return redirect()->route('admin.users')->with('success', 'User berhasil menjadi admin');
    }

    public function removeAdmin(User $user): RedirectResponse
    {
        $user->update(['is_admin' => false]);
        return redirect()->route('admin.users')->with('success', 'User dihapus dari admin');
    }

    public function deleteUser(User $user): RedirectResponse
    {
        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User berhasil dihapus');
    }
}
