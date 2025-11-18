<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adidas - Official Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            width: 200px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 50;
        }
        .dropdown-menu.show {
            display: block;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="/" class="flex items-center">
                        <img class="h-8 w-auto" src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/20/Adidas_Logo.svg/2560px-Adidas_Logo.svg.png" alt="Adidas">
                    </a>
                </div>

                

                <!-- Right side buttons -->
                <div class="flex items-center space-x-4">
                    <a href="{{ route('cart') }}" class="text-gray-900 hover:text-gray-700" title="Keranjang">
                        <i class="fas fa-shopping-cart text-xl"></i>
                    </a>
                    <div class="relative">
                        <button id="profileButton" class="text-gray-900 hover:text-gray-700">
                            <i class="fas fa-user text-xl"></i>
                        </button>
                        <div id="profileDropdown" class="dropdown-menu">
                            <div class="py-2">
                                @auth
                                    @if(auth()->user()->is_admin)
                                        <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-blue-700 font-bold hover:bg-blue-50">
                                            <i class="fas fa-crown mr-2"></i>Admin Panel
                                        </a>
                                        <hr class="my-1">
                                    @endif
                                    <a href="{{ route('customer.orders') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-receipt mr-2"></i>My Orders
                                    </a>
                                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-cog mr-2"></i>Settings
                                    </a>
                                    <hr class="my-1">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-700 hover:bg-red-50">
                                            <i class="fas fa-sign-out-alt mr-2"></i>Sign Out
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Sign In</a>
                                    <a href="{{ route('register') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Register</a>
                                @endauth
                            </div>
                        </div>
                    </div>
                    <button class="md:hidden text-gray-900 hover:text-gray-700">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-12">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-wider">Products</h3>
                    <ul class="mt-4 space-y-2">
                        <li><a href="#" class="text-gray-300 hover:text-white text-sm">Shoes</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white text-sm">Clothing</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white text-sm">Accessories</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white text-sm">New Arrivals</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-wider">Support</h3>
                    <ul class="mt-4 space-y-2">
                        <li><a href="#" class="text-gray-300 hover:text-white text-sm">Help</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white text-sm">Returns</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white text-sm">Shipping</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white text-sm">Size Guide</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-wider">Company</h3>
                    <ul class="mt-4 space-y-2">
                        <li><a href="#" class="text-gray-300 hover:text-white text-sm">About Us</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white text-sm">Careers</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white text-sm">Press</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white text-sm">Sustainability</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-wider">Legal</h3>
                    <ul class="mt-4 space-y-2">
                        <li><a href="#" class="text-gray-300 hover:text-white text-sm">Privacy Policy</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white text-sm">Terms of Service</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white text-sm">Cookie Policy</a></li>
                    </ul>
                </div>
            </div>
            <div class="mt-8 border-t border-gray-700 pt-8">
                <p class="text-gray-400 text-sm text-center">&copy; 2025 Adidas. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        $(document).ready(function() {
            const profileButton = $('#profileButton');
            const profileDropdown = $('#profileDropdown');
            
            // Toggle dropdown when clicking the profile button
            profileButton.on('click', function(e) {
                e.stopPropagation();
                profileDropdown.toggleClass('show');
            });
            
            // Close dropdown when clicking outside
            $(document).on('click', function(e) {
                if (!profileButton.is(e.target) && !profileDropdown.is(e.target) && profileDropdown.has(e.target).length === 0) {
                    profileDropdown.removeClass('show');
                }
            });
        });
    </script>
</body>
</html>