<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Shopping Cart</h1>

    @if(count($cartItems) > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Cart Items -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-sm">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <div class="flex justify-between items-center">
                            <h2 class="text-lg font-semibold text-gray-900">Cart Items ({{ count($cartItems) }})</h2>
                            <button wire:click="clearCart" class="text-red-600 hover:text-red-800 text-sm font-medium">
                                Clear Cart
                            </button>
                        </div>
                    </div>

                    <div class="divide-y divide-gray-200">
                        @foreach($cartItems as $item)
                            <div class="px-6 py-4 flex items-center space-x-4">
                                <img src="{{ Str::startsWith($item['image'], ['http', 'https']) ? $item['image'] : asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="w-16 h-16 object-cover rounded">

                                <div class="flex-1">
                                    <h3 class="text-sm font-medium text-gray-900">{{ $item['name'] }}</h3>
                                    <p class="text-sm text-gray-500">৳{{ number_format($item['price'], 0) }}</p>
                                    @if(isset($item['order_type']) && $item['order_type'] === 'pre-order')
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-800 mt-1">
                                            Pre-Order
                                        </span>
                                    @endif
                                </div>

                                <div class="flex items-center space-x-2">
                                    <button wire:click="updateQuantity('{{ $item['id'] }}', {{ $item['quantity'] - 1 }})"
                                            class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center hover:bg-gray-300"
                                            {{ $item['quantity'] <= 1 ? 'disabled' : '' }}>
                                        <span class="text-sm font-medium">-</span>
                                    </button>
                                    <span class="w-12 text-center text-sm font-medium">{{ $item['quantity'] }}</span>
                                    <button wire:click="updateQuantity('{{ $item['id'] }}', {{ $item['quantity'] + 1 }})"
                                            class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center hover:bg-gray-300">
                                        <span class="text-sm font-medium">+</span>
                                    </button>
                                </div>

                                <div class="text-right">
                                    <p class="text-sm font-medium text-gray-900">৳{{ number_format($item['subtotal'], 0) }}</p>
                                    <button wire:click="removeFromCart('{{ $item['id'] }}')"
                                            class="text-red-600 hover:text-red-800 text-xs">
                                        Remove
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Order Summary</h2>

                    <div class="mb-4">
                        <label for="shipping_location" class="block text-sm font-medium text-gray-700 mb-2">
                            Shipping Location
                        </label>
                        <select wire:model.live="selectedShippingLocation" id="shipping_location"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select Location</option>
                            @foreach($shippingLocations as $location)
                                <option value="{{ $location->id }}">
                                    {{ $location->name }} - ৳{{ number_format($location->shipping_cost, 0) }} ({{ $location->delivery_days }} days)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-medium">৳{{ number_format($cartTotal, 0) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Shipping</span>
                            <span class="font-medium">
                                @if($shippingCost > 0)
                                    ৳{{ number_format($shippingCost, 0) }}
                                @else
                                    Free
                                @endif
                            </span>
                        </div>
                        @if($selectedShippingLocation)
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Delivery Time</span>
                                <span class="font-medium">{{ $deliveryDays }} days</span>
                            </div>
                        @endif
                        <div class="border-t pt-3">
                            <div class="flex justify-between">
                                <span class="text-base font-medium text-gray-900">Total</span>
                                <span class="text-base font-bold text-gray-900">৳{{ number_format($finalTotal, 0) }}</span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('checkout') }}" class="w-full bg-blue-600 text-white py-3 rounded-md hover:bg-blue-700 font-medium mt-6 inline-block text-center"
                            @if(!$selectedShippingLocation) onclick="return false;" @endif>
                        Proceed to Checkout
                    </a>

                    @if(!$selectedShippingLocation)
                        <p class="text-xs text-red-600 mt-2">Please select a shipping location to continue</p>
                    @endif

                    <a href="{{ route('home') }}" class="block w-full bg-gray-100 text-gray-700 py-3 rounded-md hover:bg-gray-200 font-medium text-center mt-3">
                        Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-12">
            <div class="max-w-md mx-auto">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Your cart is empty</h3>
                <p class="mt-1 text-sm text-gray-500">Start adding some products to your cart.</p>
                <div class="mt-6">
                    <a href="{{ route('home') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                        Go to Products
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
