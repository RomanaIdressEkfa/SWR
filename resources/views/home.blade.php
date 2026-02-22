<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SWR') }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('brand.ico') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;500;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Ubuntu', sans-serif;
        }
    </style>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
</head>
<body class="font-sans antialiased bg-gray-50">
    <div class="min-h-screen">
        <!-- Header -->
        @livewire('header')

        <main>
            <!-- Hero Section (Screenshot 1) -->
            <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Find Your Perfect Fit -->
                    <div class="relative h-[400px] rounded-3xl overflow-hidden group">
                        <img src="{{ asset('storage/cover/in-stock.jpeg') }}" alt="Fashion" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        <div class="absolute inset-0 bg-black/60 flex flex-col items-center justify-center text-center px-8">
                            <h2 class="text-4xl font-bold text-white mb-4">Find Your Perfect Fit</h2>
                            <p class="text-gray-200 mb-8 max-w-md">Discover the latest fashion trends, accessories, and essentials for every occasion. Shop now and embrace your beauty with our curated selection!</p>
                            <a href="{{ route('in-stock.categories') }}" class="bg-white text-black px-10 py-3 rounded-xl font-bold hover:bg-gray-100 transition-colors">In Stock</a>
                        </div>
                    </div>

                    <!-- Pre-Order Exclusive -->
                    <div class="relative h-[400px] rounded-3xl overflow-hidden group">
                        <img src="{{ asset('storage/cover/pre-order.jpeg') }}" alt="Pre-order" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        <div class="absolute inset-0 bg-black/60 flex flex-col items-center justify-center text-center px-8">
                            <h2 class="text-4xl font-bold text-white mb-4">Pre Order</h2>
                            <p class="text-gray-200 mb-8 max-w-md">Get early access to our upcoming collections and special deals. Reserve your favorite items today!</p>
                            <a href="{{ route('pre-order.categories') }}" class="bg-white text-black px-10 py-3 rounded-xl font-bold hover:bg-gray-100 transition-colors">Pre Order</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search Bar Section -->
            <div class="bg-gray-50 py-8 border-b border-gray-100" x-data="{ search: '' }">
                <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400 group-focus-within:text-rose-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text"
                               x-model="search"
                               @input.debounce.500ms="window.location.href = '{{ url('/products') }}?search=' + search"
                               placeholder="Search for products, categories, or brands..."
                               class="block w-full pl-12 pr-4 py-4 bg-white border border-gray-200 rounded-2xl leading-5 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-rose-500 sm:text-lg shadow-sm group-hover:shadow-md transition-all duration-300">
                        <button @click="window.location.href = '{{ url('/products') }}?search=' + search" class="absolute inset-y-2 right-2 px-6 bg-[#ff3838] text-white rounded-xl font-medium hover:bg-red-600 transition-colors hidden sm:block cursor-pointer">
                            Search
                        </button>
                    </div>
                </div>
            </div>

            <!-- Best Selling Products -->
            <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 py-16">
                <div class="flex items-center justify-between mb-10">
                    <div class="relative">
                        <h2 class="text-3xl font-bold flex gap-2">
                            <span class="text-rose-500">Best Selling</span>
                            <span class="text-gray-900">Products</span>
                        </h2>
                        <div class="absolute -bottom-2 left-0 w-24 h-1 bg-rose-500 rounded-full"></div>
                    </div>
                    <a href="{{ url('/products') }}" class="group relative overflow-hidden rounded-lg px-8 py-2.5 font-bold text-white transition-colors duration-300 bg-black">
                        <div class="absolute inset-0 bg-[#ff3838] transition-[clip-path] duration-500 ease-out [clip-path:polygon(0_calc(100%_-_20px),20px_100%,20px_100%,0_100%)] group-hover:[clip-path:polygon(0_0,100%_0,100%_100%,0_100%)]"></div>
                        <span class="relative z-10 flex items-center justify-center gap-2">
                            See More
                            <svg class="h-5 w-5 transition-transform duration-300 group-hover:translate-x-1"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </span>
                    </a>
                </div>
                @livewire('home.product-section', ['type' => 'best_selling'])
            </div>

            <!-- Most Viewed Products -->
            <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 py-16 bg-white">
                <div class="flex items-center justify-between mb-10">
                    <div class="relative">
                        <h2 class="text-3xl font-bold flex gap-2">
                            <span class="text-rose-500">Most Viewed</span>
                            <span class="text-gray-900">Products</span>
                        </h2>
                        <div class="absolute -bottom-2 left-0 w-24 h-1 bg-rose-500 rounded-full"></div>
                    </div>
                    <a href="{{ url('/products') }}" class="group relative overflow-hidden rounded-lg px-8 py-2.5 font-bold text-white transition-colors duration-300 bg-black">
                        <div class="absolute inset-0 bg-[#ff3838] transition-[clip-path] duration-500 ease-out [clip-path:polygon(0_calc(100%_-_20px),20px_100%,20px_100%,0_100%)] group-hover:[clip-path:polygon(0_0,100%_0,100%_100%,0_100%)]"></div>
                        <span class="relative z-10 flex items-center justify-center gap-2">
                            See More
                            <svg class="h-5 w-5 transition-transform duration-300 group-hover:translate-x-1"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </span>
                    </a>
                </div>
                @livewire('home.product-section', ['type' => 'most_viewed'])
            </div>

            <!-- Store Info Section Removed -->
        </main>

        <!-- Footer -->
        @livewire('footer')
    </div>

    @livewireScripts
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('toast', (event) => {
                Toastify({
                    text: event[0].message,
                    duration: 3000,
                    close: true,
                    gravity: "top",
                    position: "right",
                    stopOnFocus: true,
                    style: {
                        background: event[0].type === 'success' ? "#10b981" : "#ef4444",
                    },
                }).showToast();
            });
        });
    </script>
</body>
</html>
