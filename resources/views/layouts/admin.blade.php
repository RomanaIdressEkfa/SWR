<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Admin Dashboard</title>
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
    <style>
        /* Custom Scrollbar for Sidebar */
        .sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-scroll::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: #e5e7eb;
            border-radius: 10px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: #d1d5db;
        }

        /* For Firefox */
        .sidebar-scroll {
            scrollbar-width: thin;
            scrollbar-color: #e5e7eb transparent;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="font-sans antialiased bg-gray-50" x-data="{ sidebarOpen: window.innerWidth >= 1024 }">
    <div class="flex overflow-hidden h-screen">
        <!-- Sidebar -->
        <aside
            class="flex fixed inset-y-0 left-0 z-50 flex-col w-64 h-full bg-white border-r border-gray-200 transition-all duration-300 transform lg:relative print:hidden"
            :class="{
                    '-translate-x-full lg:hidden': !sidebarOpen,
                    'translate-x-0': sidebarOpen
                }" x-cloak>
            <div class="flex justify-between items-center px-6 h-16 bg-white border-b border-gray-200 shrink-0">
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('brand.png') }}" alt="SWR Logo" class="object-cover w-8 h-8 rounded-lg">
                    <span class="text-xl font-bold tracking-tight text-gray-900">Demo Admin</span>
                </div>
                <button @click="sidebarOpen = false" class="text-gray-500 lg:hidden hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <nav class="overflow-y-auto overflow-x-hidden flex-1 p-4 space-y-6 sidebar-scroll">
                @php
                    $pendingPreOrders = \App\Models\Order::where('order_type', 'pre-order')->where('status', 'pending')->count();
                    $pendingOrders = \App\Models\Order::where('order_type', 'regular')
                        ->where(function ($q) {
                            $q->where('source', '!=', 'pos')->orWhereNull('source');
                        })
                        ->where('status', 'pending')
                        ->count();
                    $pendingPOS = \App\Models\Order::where('source', 'pos')
                        ->where('status', 'pending')
                        ->count();
                    $totalProducts = \App\Models\Product::count();
                    $totalCategories = \App\Models\Category::count();
                    $outOfStockCount = \App\Models\Product::where('stock_quantity', '<=', 0)->count();
                @endphp
                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center px-4 py-2.5 mb-2 text-sm font-medium rounded-xl transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                    <svg class="mr-3 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard
                </a>

                <!-- POS -->
                <div x-data="{ open: {{ request()->routeIs('admin.pos.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open" class="flex justify-between items-center p-2 px-4 mb-2 w-full text-xs font-semibold tracking-wider text-gray-600 uppercase bg-gray-50 rounded-lg transition-colors cursor-pointer focus:outline-none hover:bg-gray-100">
                        <span>POS</span>
                        <svg x-show="open" class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                        <svg x-show="!open" class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                    <div x-show="open" x-collapse class="space-y-1">
                        <a href="{{ route('admin.pos.new') }}"
                            class="flex items-center px-4 py-2.5 text-sm font-medium rounded-xl transition-colors {{ request()->routeIs('admin.pos.new') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                            <svg class="mr-3 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            New Sale
                        </a>
                        <a href="{{ route('admin.pos.history') }}" class="flex items-center px-4 py-2.5 text-sm font-medium rounded-xl transition-colors {{ request()->routeIs('admin.pos.history') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                                <svg class="mr-3 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span class="flex-1">Sales History</span>
                            </a>
                    </div>
                </div>

                <!-- Inventory -->
                <div x-data="{ open: {{ request()->routeIs('admin.products.*') || request()->routeIs('admin.categories.*') || request()->routeIs('admin.stock-alert') ? 'true' : 'false' }} }">
                    <button @click="open = !open" class="flex justify-between items-center p-2 px-4 mb-2 w-full text-xs font-semibold tracking-wider text-gray-600 uppercase bg-gray-50 rounded-lg transition-colors cursor-pointer focus:outline-none hover:bg-gray-100">
                        <span>Product</span>
                        <svg x-show="open" class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                        <svg x-show="!open" class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                    <div x-show="open" x-collapse class="space-y-1">
                        <a href="{{ route('admin.products.index') }}"
                            class="flex items-center px-4 py-2.5 text-sm font-medium rounded-xl transition-colors {{ request()->routeIs('admin.products.index') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                            <svg class="mr-3 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            <span class="flex-1">Product List</span>
                            <span class="px-2 py-0.5 text-xs font-bold text-gray-600 bg-gray-100 rounded-full">{{ $totalProducts }}</span>
                        </a>
                        <a href="{{ route('admin.categories.index') }}"
                            class="flex items-center px-4 py-2.5 text-sm font-medium rounded-xl transition-colors {{ request()->routeIs('admin.categories.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                            <svg class="mr-3 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                            <span class="flex-1">Category</span>
                            <span class="px-2 py-0.5 text-xs font-bold text-gray-600 bg-gray-100 rounded-full">{{ $totalCategories }}</span>
                        </a>
                        <a href="{{ route('admin.stock-alert') }}"
                            class="flex items-center px-4 py-2.5 text-sm font-medium rounded-xl transition-colors {{ request()->routeIs('admin.stock-alert') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                            <svg class="mr-3 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <span class="flex-1">Stock Alert</span>
                            @if($outOfStockCount > 0)
                                <span class="px-2 py-0.5 text-xs font-bold text-white bg-rose-500 rounded-full">{{ $outOfStockCount }}</span>
                            @endif
                        </a>
                    </div>
                </div>

                <!-- Order -->
                <div x-data="{ open: {{ request()->routeIs('admin.orders.*') || request()->routeIs('admin.pre-orders.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open" class="flex justify-between items-center p-2 px-4 mb-2 w-full text-xs font-semibold tracking-wider text-gray-600 uppercase bg-gray-50 rounded-lg transition-colors cursor-pointer focus:outline-none hover:bg-gray-100">
                        <span>Order</span>
                        <svg x-show="open" class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                        <svg x-show="!open" class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                    <div x-show="open" x-collapse class="space-y-1">
                        <a href="{{ route('admin.orders.index') }}" class="flex items-center px-4 py-2.5 text-sm font-medium rounded-xl transition-colors {{ request()->routeIs('admin.orders.index') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                            <svg class="mr-3 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            <span class="flex-1">Orders</span>
                            @if($pendingOrders > 0)
                                <span class="px-2 py-0.5 text-xs font-bold text-white bg-rose-500 rounded-full">{{ $pendingOrders }}</span>
                            @endif
                        </a>

                        <a href="{{ route('admin.pre-orders.index') }}"
                            class="flex items-center px-4 py-2.5 text-sm font-medium rounded-xl transition-colors {{ request()->routeIs('admin.pre-orders.index') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                            <svg class="mr-3 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="flex-1">Pre-Orders</span>
                            @if($pendingPreOrders > 0)
                                <span
                                    class="px-2 py-0.5 text-xs font-bold text-white bg-red-500 rounded-full">{{ $pendingPreOrders }}</span>
                            @endif
                        </a>
                    </div>
                </div>

                <!-- Users -->
                <div x-data="{ open: {{ request()->routeIs('admin.customers.*') || request()->routeIs('admin.users.*') || request()->routeIs('admin.roles.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open" class="flex justify-between items-center p-2 px-4 mb-2 w-full text-xs font-semibold tracking-wider text-gray-600 uppercase bg-gray-50 rounded-lg transition-colors cursor-pointer focus:outline-none hover:bg-gray-100">
                        <span>Users</span>
                        <svg x-show="open" class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                        <svg x-show="!open" class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                    <div x-show="open" x-collapse class="space-y-1">
                        <a href="{{ route('admin.customers.index') }}"
                            class="flex items-center px-4 py-2.5 text-sm font-medium rounded-xl transition-colors {{ request()->routeIs('admin.customers.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                            <svg class="mr-3 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            Customers
                        </a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.users.index') }}"
                                class="flex items-center px-4 py-2.5 text-sm font-medium rounded-xl transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                                <svg class="mr-3 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                Employees
                            </a>
                            <a href="{{ route('admin.roles.index') }}"
                                class="flex items-center px-4 py-2.5 text-sm font-medium rounded-xl transition-colors {{ request()->routeIs('admin.roles.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                                <svg class="mr-3 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                                Roles
                            </a>
                        @endif
                    </div>
                </div>

                <!-- System -->
                <div x-data="{ open: {{ request()->routeIs('admin.shipping.*') || request()->routeIs('admin.settings.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open" class="flex justify-between items-center p-2 px-4 mb-2 w-full text-xs font-semibold tracking-wider text-gray-600 uppercase bg-gray-50 rounded-lg transition-colors cursor-pointer focus:outline-none hover:bg-gray-100">
                        <span>System</span>
                        <svg x-show="open" class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                        <svg x-show="!open" class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                    <div x-show="open" x-collapse class="space-y-1">
                        <a href="{{ route('admin.shipping.index') }}"
                            class="flex items-center px-4 py-2.5 text-sm font-medium rounded-xl transition-colors {{ request()->routeIs('admin.shipping.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                            <svg class="mr-3 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Shipping Locations
                        </a>
                        <a href="{{ route('admin.settings.index') }}"
                            class="flex items-center px-4 py-2.5 text-sm font-medium rounded-xl transition-colors {{ request()->routeIs('admin.settings.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                            <svg class="mr-3 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Settings
                        </a>
                    </div>
                </div>
            </nav>

            <!-- Sidebar Footer -->
            <div class="p-4 border-t border-gray-100 bg-gray-50/50 shrink-0">
                <div class="space-y-1">
                    <a href="{{ route('home') }}" target="_blank"
                        class="flex items-center px-4 py-2 text-sm font-medium text-gray-600 rounded-xl border border-transparent transition-all hover:bg-white hover:text-blue-600 hover:border-gray-200">
                        <svg class="mr-3 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                        Visit Website
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="block">
                        @csrf
                        <button type="submit"
                            class="flex items-center px-4 py-2 w-full text-sm font-medium text-red-600 rounded-xl transition-colors cursor-pointer hover:bg-red-50">
                            <svg class="mr-3 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex overflow-hidden flex-col flex-1">
            <!-- Header -->
            <header class="flex justify-between items-center px-6 h-16 bg-white border-b border-gray-200 shrink-0 print:hidden">
                <div class="flex items-center space-x-4">
                    <button @click="sidebarOpen = !sidebarOpen"
                        class="p-2 text-gray-500 rounded-lg transition-colors cursor-pointer hover:text-gray-700 hover:bg-gray-100 focus:outline-none">
                        <template x-if="!sidebarOpen">
                            <!-- right-arrow-from-bucket -->
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </template>
                        <template x-if="sidebarOpen">
                            <!-- Left-arrow-from-bucket -->
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16l-4-4m0 0l4-4m-4 4H17m-6 4v1a3 3 0 003 3H18a3 3 0 003-3V7a3 3 0 00-3-3h-4a3 3 0 00-3 3v1" />
                            </svg>
                        </template>
                    </button>
                    <div class="hidden md:block">
                        @php
                            $hour = date('H');
                            $greeting = 'Good Morning';
                            if ($hour >= 12 && $hour < 17)
                                $greeting = 'Good Afternoon';
                            elseif ($hour >= 17 && $hour < 21)
                                $greeting = 'Good Evening';
                            elseif ($hour >= 21 || $hour < 5)
                                $greeting = 'Good Night';
                        @endphp
                        <h1 class="text-lg font-semibold text-gray-800">
                            {{ $greeting }}, <span class="text-blue-600">{{ auth()->user()->name }}</span>
                        </h1>
                        <p class="text-xs font-medium text-gray-500">Welcome back to your dashboard</p>
                    </div>
                </div>

                <div class="flex items-center space-x-3 lg:space-x-6">
                    <div class="hidden items-center space-x-3 lg:flex">
                        <div class="flex flex-col items-end pr-4 border-r border-gray-200">
                            <span class="text-xs font-bold tracking-wider text-gray-400 uppercase">Current Date</span>
                            <span id="currentDate"
                                class="text-sm font-semibold text-gray-700">{{ date('l, F d, Y') }}</span>
                        </div>
                        <div class="flex flex-col items-end">
                            <span class="text-xs font-bold tracking-wider text-gray-400 uppercase">Current Time</span>
                            <span id="currentTime"
                                class="text-sm font-semibold text-blue-600">{{ date('h:i:s A') }}</span>
                        </div>
                    </div>

                    <div class="flex items-center space-x-2">
                        <a href="{{ route('admin.pos.new') }}"
                            class="inline-flex items-center px-4 py-2.5 text-sm font-bold text-white bg-rose-500 rounded-xl shadow-lg transition-all hover:bg-rose-600 shadow-rose-200 active:transform active:scale-95">
                            <svg class="mr-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            Point of Sale
                        </a>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="overflow-y-auto flex-1 p-8">
                @isset($slot)
                    {{ $slot }}
                @else
                    @yield('content')
                @endisset
            </main>
        </div>
    </div>
    @livewireScripts
    @livewire('wire-elements-modal')
    <script>
        // Update time every second
        setInterval(() => {
            const now = new Date();
            const timeStr = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
            document.getElementById('currentTime').innerText = timeStr;
        }, 1000);

        document.addEventListener('livewire:init', () => {
            Livewire.on('swal', (event) => {
                const data = Array.isArray(event) ? event[0] : event;
                Swal.fire(data);
            });

            Livewire.on('toast', (event) => {
                const data = Array.isArray(event) ? event[0] : event;
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: data.type === 'success' ? 'success' : 'error',
                    title: data.message,
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                });
            });
        });

        // Handle standard session success/error messages
        @if(session('success'))
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });
        @endif
        @if(session('error'))
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: "{{ session('error') }}",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });
        @endif
    </script>
    @livewire('livewire-ui-modal')
</body>

</html>
