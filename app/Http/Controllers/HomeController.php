<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class HomeController extends Controller
{
    /**
     * Show the checkout page for a specific product.
     */
    public function checkout($id)
    {
        $products = $this->allProducts();
        $product = collect($products)->firstWhere('id', (int)$id);
        if (!$product) {
            abort(404);
        }
        return view('checkout', compact('product'));
    }
    /**
     * Show the cart page.
     */
    public function cart()
    {
        // Get cart from session
        $cart = session()->get('cart', []);
        return view('cart', compact('cart'));
    }

    /**
     * Show the 'Woman' product page.
     */
    public function women()
    {
        $all = $this->allProducts();
        // Filter by category 'women' or gender 'women' (for backward compatibility)
        $products = array_values(array_filter($all, function ($p) {
            return (isset($p['category']) && $p['category'] === 'women') || 
                   (isset($p['gender']) && $p['gender'] === 'women');
        }));
        return view('women', compact('products'));
    }
    // ...existing code...
    public function index()
    {
        $products = $this->allProducts();

        return view('home', compact('products'));
    }

    /**
     * Show the 'Man' product page.
     */
    public function man()
    {
        // Only show products intended for the 'man' collection.
        $all = $this->allProducts();
        // Filter by category 'man' or gender 'man' (for backward compatibility)
        $products = array_values(array_filter($all, function ($p) {
            return (isset($p['category']) && $p['category'] === 'man') || 
                   (isset($p['gender']) && $p['gender'] === 'man');
        }));
        return view('man', compact('products'));
    }

    /**
     * Show the 'Kids' product page.
     */
    public function kids()
    {
        // Only show products intended for the 'kids' collection.
        $all = $this->allProducts();
        // Filter by category 'kids'
        $products = array_values(array_filter($all, function ($p) {
            return isset($p['category']) && $p['category'] === 'kids';
        }));
        return view('kids', compact('products'));
    }

    /**
     * Get products from database with fallback to sample data.
     */
    protected function allProducts()
    {
        // Get active products from database
        $dbProducts = Product::where('is_active', true)->get(['id', 'name', 'price', 'image', 'category', 'description'])->toArray();
        
        // If database has products, return them
        if (!empty($dbProducts)) {
            // Format database products to match the expected structure
            return array_map(function($product) {
                return [
                    'id' => $product['id'],
                    'name' => $product['name'],
                    'price' => (int)$product['price'],
                    'image' => $product['image'] ?: 'default.png',
                    'category' => $product['category'] ?: 'shoes',
                    'description' => $product['description'] ?: 'No description available',
                ];
            }, $dbProducts);
        }
        
        // Fallback to sample products if database is empty
        return [
            [
                'id' => 1,
                'name' => 'Sepatu Futsal Predator League Indoor',
                'price' => 1200000,
                'image' => 'sepatu1.jpg',
                'category' => 'shoes',
                'description' => 'Sepatu futsal dengan sol tahan aus dan desain yang mendukung kontrol bola maksimal.',
            ],
            [
                'id' => 2,
                'name' => 'Predator Pro Firm Ground Boots',
                'price' => 2000000,
                'image' => 'sepatu2.png',
                'category' => 'shoes',
                'description' => 'Boots firm ground yang dirancang untuk traksi optimal pada permukaan keras.',
            ],
            [
                'id' => 3,
                'name' => 'Sepatu Response Runner',
                'price' => 750000,
                'image' => 'sepatu3.png',
                'category' => 'shoes',
                'description' => 'Ringan dan responsif, cocok untuk lari sehari-hari dan latihan ringan.',
            ],
            [
                'id' => 4,
                'name' => 'Top Sala Competition 2 Indoor Boots',
                'price' => 950000,
                'image' => 'sepatu4.png',
                'category' => 'shoes',
                'description' => 'Desain indoor yang nyaman dengan grip yang baik untuk lapangan dalam ruangan.',
            ],
            [
                'id' => 5,
                'name' => 'SEPATU ADIDAS 20th CENTURY FOX HOME ALONE GRAND COURT',
                'price' => 1100000,
                'image' => 'sepatu5.png',
                'category' => 'shoes',
                'description' => 'Sepatu kasual bergaya retro, cocok untuk penampilan sehari-hari.',
            ],
            [
                'id' => 6,
                'name' => 'Sepatu Lifestyle Court Comfort Grand Court Cloudfoam',
                'price' => 880000,
                'image' => 'sepatu6.png',
                'category' => 'shoes',
                'description' => 'Boots ringan dan nyaman untuk pertandingan indoor.',
            ],
            [
                'id' => 7,
                'name' => 'Sepatu Harden Volume 9',
                'price' => 2600000,
                'image' => 'sepatu7.png',
                'category' => 'shoes',
                'description' => 'Sepatu performa dengan teknologi Lightstrike untuk pergerakan ringan.',
            ],
            [
                'id' => 8,
                'name' => 'Ultimashow Shoes',
                'price' => 760000,
                'image' => 'sepatu8.png',
                'category' => 'shoes',
                'description' => 'Running shoes for speed and stability',
            ]
        ];
    }

    /**
     * Show product detail page for given product id.
     */
    public function product($id)
    {
        $products = $this->allProducts();
        // find product by id
        $product = collect($products)->firstWhere('id', (int) $id);
        if (!$product) {
            abort(404);
        }
        return view('product', compact('product'));
    }

    /**
     * Add product to cart (store in session).
     */
    public function addToCart(Request $request)
    {
        $productId = $request->input('product_id');
        $size = $request->input('size');
        
        // Validate
        if (!$productId || !$size) {
            return redirect()->back()->withErrors('Produk atau size tidak valid.');
        }

        // Get product
        $products = $this->allProducts();
        $product = collect($products)->firstWhere('id', (int) $productId);
        if (!$product) {
            abort(404);
        }

        // Get or initialize cart from session
        $cart = $request->session()->get('cart', []);
        
        // Create unique key: product_id + size
        $cartKey = $productId . '_' . $size;
        
        // Add or update item in cart
        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += 1;
        } else {
            $cart[$cartKey] = [
                'id' => $productId,
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'size' => $size,
                'quantity' => 1
            ];
        }

        // Store cart in session
        $request->session()->put('cart', $cart);

    // Remember the product the user added so the cart "back" button can return to it
    $request->session()->put('back_to_product', $productId);

        // Redirect to cart page
        return redirect()->route('cart')->with('success', 'Produk ditambahkan ke keranjang!');
    }

    /**
     * Process the checkout form submitted from the cart page.
     * This will create a minimal 'order' in session and clear the cart.
     */
    public function processCheckout(Request $request)
    {
        $cart = $request->session()->get('cart', []);

        // If cart is empty but product_id is posted (direct checkout from product page), build a temporary cart
        if (empty($cart) && $request->filled('product_id')) {
            $productId = $request->input('product_id');
            $quantity = (int) $request->input('quantity', 1);

            $products = $this->allProducts();
            $product = collect($products)->firstWhere('id', (int)$productId);
            if (!$product) {
                return redirect()->route('home')->withErrors('Produk tidak ditemukan.');
            }

            $cartKey = $productId . '_default';
            $cart = [
                $cartKey => [
                    'id' => $productId,
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'image' => $product['image'],
                    'size' => $request->input('size', null),
                    'quantity' => $quantity,
                ]
            ];
        }

        if (empty($cart)) {
            return redirect()->route('cart')->withErrors('Keranjang kosong.');
        }

        // Calculate total
        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

        // Create a simple order record in session (placeholder for real order persistence)
        $order = [
            'id' => uniqid('order_'),
            'items' => $cart,
            'total' => $total,
            'created_at' => now()->toDateTimeString(),
        ];

        $request->session()->put('last_order', $order);

        // Clear the cart
        $request->session()->forget('cart');

        // Redirect to invoice page so the user sees the created order
        return redirect()->route('invoice')->with('success', 'Checkout berhasil — pesanan dibuat.');
    }

    /**
     * Show invoice for the last order stored in session.
     */
    public function invoice(Request $request)
    {
        $order = $request->session()->get('last_order');

        if (!$order) {
            return redirect()->route('home')->withErrors('Tidak ada pesanan terakhir.');
        }

        return view('invoice', compact('order'));
    }

    /**
     * Remove item from cart (or decrease quantity).
     */
    public function removeFromCart(Request $request, $key)
    {
        $cart = $request->session()->get('cart', []);
        
        if (isset($cart[$key])) {
            // Decrease quantity
            if ($cart[$key]['quantity'] > 1) {
                $cart[$key]['quantity'] -= 1;
            } else {
                // Remove if quantity is 1
                unset($cart[$key]);
            }
            
            // Store updated cart in session
            $request->session()->put('cart', $cart);
        }

        return redirect()->route('cart')->with('success', 'Keranjang diperbarui.');
    }
}