<header class="bg-white border-b border-gray-100 sticky top-0 z-50" x-data="{ mobileMenuOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('home') }}" wire:navigate @click="mobileMenuOpen = false" class="flex items-center">
                    <img src="{{ asset('brand.png') }}" alt="SWR" class="h-16 w-auto">
                </a>
            </div>

            <!-- Desktop Navigation Links -->
            <nav class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" wire:navigate class="{{ request()->routeIs('home') ? 'text-red-500' : 'text-gray-700' }} hover:text-red-600 font-medium transition-colors">
                    Home
                </a>
                <a href="{{ route('products.index') }}" wire:navigate
                    class="{{ request()->routeIs('products.index') ? 'text-red-500' : 'text-gray-700' }} hover:text-red-500 font-medium transition-colors">
                    All Products
                </a>
                @auth
                    <a href="{{ route('orders.index') }}" wire:navigate
                        class="{{ request()->routeIs('orders.index') ? 'text-red-500' : 'text-gray-700' }} hover:text-red-500 font-medium transition-colors">
                        My Orders
                    </a>
                @endauth

                <!-- Cart Icon -->
                <div class="relative" x-data="{ cartOpen: false }">
                    <button @click="cartOpen = !cartOpen"
                        class="text-gray-700 hover:text-red-500 p-2 transition-colors relative cursor-pointer">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        @if($cartCount > 0)
                            <span
                                class="absolute top-0 right-0 bg-red-500 text-white text-[10px] rounded-full h-4 w-4 flex items-center justify-center">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </button>

                    <!-- Cart Dropdown -->
                    <div x-show="cartOpen" @click.away="cartOpen = false"
                        x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="transform opacity-0 scale-95"
                        x-transition:enter-end="transform opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="transform opacity-100 scale-100"
                        x-transition:leave-end="transform opacity-0 scale-95"
                        class="absolute right-0 mt-2 w-80 bg-white rounded-md shadow-lg py-1 z-50 border">

                        @if(count($cartItems) > 0)
                            <div class="px-4 py-2 border-b">
                                <h3 class="text-lg font-semibold">Shopping Cart</h3>
                            </div>

                            <div class="max-h-64 overflow-y-auto">
                                @foreach($cartItems as $item)
                                    <div class="px-4 py-3 border-b hover:bg-gray-50">
                                        <div class="flex items-center space-x-3">
                                            <img src="{{ Str::startsWith($item['image'], ['http', 'https']) ? $item['image'] : asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}"
                                                class="w-12 h-12 object-cover rounded">
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-medium text-gray-900 truncate">{{ $item['name'] }}</p>
                                                <p class="text-sm text-gray-600">৳{{ number_format($item['price'], 0) }} ×
                                                    {{ $item['quantity'] }}</p>
                                                <p class="text-sm font-medium text-gray-900">
                                                    ৳{{ number_format($item['subtotal'], 0) }}</p>
                                            </div>
                                            <button wire:click="removeFromCart({{ $item['id'] }})"
                                                class="text-red-600 hover:text-red-800 p-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="px-4 py-3 border-t bg-gray-50">
                                <div class="flex justify-between items-center mb-3">
                                    <span class="font-semibold">Total: ৳{{ number_format($cartTotal, 0) }}</span>
                                    <button wire:click="clearCart" class="text-sm text-red-600 hover:text-red-800">
                                        Clear Cart
                                    </button>
                                </div>
                                <div class="space-y-2">
                                    <a href="{{ url('/cart') }}" wire:navigate
                                        class="block w-full bg-rose-500 text-white text-center px-4 py-2 rounded-md hover:bg-rose-600 font-medium">
                                        View Cart
                                    </a>
                                    <a href="{{ url('/checkout') }}" wire:navigate
                                        class="block w-full bg-pink-500 text-white text-center px-4 py-2 rounded-md hover:bg-pink-600 font-medium">
                                        Checkout
                                    </a>
                                </div>
                            </div>
                        @else
                            <div class="px-4 py-8 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                                <p class="mt-2 text-sm text-gray-600">Your cart is empty</p>
                                <a href="{{ route('home') }}" wire:navigate
                                    class="mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                                    Start Shopping
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Login/Logout -->
                @auth
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                            class="group relative overflow-hidden rounded-lg px-8 py-2.5 font-bold text-white transition-all duration-300 bg-black cursor-pointer">
                            <div class="absolute inset-0 h-full w-full bg-[#ff3838] transition-all duration-300 ease-out -translate-x-full group-hover:translate-x-0"></div>
                            <span class="relative z-10 flex items-center justify-center gap-2">
                                Logout
                                <svg class="h-5 w-5 transition-transform duration-300 group-hover:translate-x-1"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" wire:navigate
                        class="group relative overflow-hidden rounded-lg px-8 py-2.5 font-bold text-white transition-all duration-300 bg-black cursor-pointer">
                        <div class="absolute inset-0 bg-[#ff3838] transition-[clip-path] duration-500 ease-out [clip-path:polygon(0_calc(100%_-_20px),20px_100%,20px_100%,0_100%)] group-hover:[clip-path:polygon(0_0,100%_0,100%_100%,0_100%)]"></div>
                        <span class="relative z-10 flex items-center justify-center gap-2">
                            Login
                            <svg class="h-5 w-5 transition-transform duration-300 group-hover:translate-x-1"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                            </svg>
                        </span>
                    </a>
                @endauth

                <!-- Facebook Icon -->
                <a href="https://facebook.com/radhikashopping" target="_blank"
                    class="w-10 h-10 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center hover:bg-blue-100 transition-colors">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                    </svg>
                </a>
            </nav>

            <!-- Mobile Hamburger Button -->
            <div class="md:hidden flex items-center space-x-4">
                <!-- Mobile Cart Icon -->
                <a href="{{ url('/cart') }}" wire:navigate @click="mobileMenuOpen = false" class="text-gray-700 hover:text-red-500 relative">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    @if($cartCount > 0)
                        <span
                            class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] rounded-full h-4 w-4 flex items-center justify-center">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

                <button @click="mobileMenuOpen = !mobileMenuOpen"
                    class="text-gray-700 hover:text-red-500 p-2 focus:outline-none cursor-pointer">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu Container -->
    <div x-show="mobileMenuOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-4"
        class="md:hidden bg-white border-t border-gray-100 py-4 px-4 space-y-4 shadow-xl absolute w-full z-40">

        <a href="{{ route('home') }}" wire:navigate @click="mobileMenuOpen = false"
            class="block py-2 text-red-500 font-bold border-b border-gray-50">
            Home
        </a>
        <a href="{{ url('/products') }}" wire:navigate @click="mobileMenuOpen = false"
            class="block py-2 text-gray-700 font-medium hover:text-red-500 border-b border-gray-50">
            All Products
        </a>
        @auth
            <a href="{{ url('/orders') }}" wire:navigate @click="mobileMenuOpen = false"
                class="block py-2 text-gray-700 font-medium hover:text-red-500 border-b border-gray-50">
                My Orders
            </a>
        @endauth
        <a href="{{ url('/cart') }}" wire:navigate @click="mobileMenuOpen = false"
            class="block py-2 text-gray-700 font-medium hover:text-red-500 border-b border-gray-50">
            My Carts
        </a>

        <!-- Mobile Login/Logout -->
        <div class="py-2">
            @auth
                <form method="POST" action="{{ route('logout') }}" @submit="mobileMenuOpen = false">
                    @csrf
                    <button type="submit"
                        class="w-full bg-[#ff3838] text-white px-6 py-3 rounded-lg font-bold flex items-center justify-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" wire:navigate @click="mobileMenuOpen = false"
                    class="group relative block w-full overflow-hidden rounded-lg px-6 py-3 font-bold text-white transition-colors duration-300 bg-black text-center">
                    <div class="absolute inset-0 bg-[#ff3838] transition-[clip-path] duration-500 ease-out [clip-path:polygon(0_calc(100%_-_20px),20px_100%,20px_100%,0_100%)] group-hover:[clip-path:polygon(0_0,100%_0,100%_100%,0_100%)]"></div>
                    <span class="relative z-10 flex items-center justify-center gap-2">
                        Login
                        <svg class="h-5 w-5 transition-transform duration-300 group-hover:translate-x-1"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                    </span>
                </a>
            @endauth
        </div>

        <!-- Mobile Facebook Icon -->
        <div class="flex justify-center pt-2">
            <a href="https://facebook.com/radhikashopping" target="_blank" @click="mobileMenuOpen = false"
                class="w-12 h-12 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center hover:bg-blue-100 transition-colors">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                </svg>
            </a>
        </div>
    </div>
</header>

@push('scripts')
    <script>
        // Alpine.js will handle the dropdown functionality
    </script>
@endpush
