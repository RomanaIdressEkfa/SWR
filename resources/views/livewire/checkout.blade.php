<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Checkout</h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Order Details -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Order Details</h2>

            @if(count($cartItems) > 0)
                <div class="space-y-4">
                    @foreach($cartItems as $item)
                        <div class="flex items-center space-x-4 pb-4 border-b border-gray-200">
                            <img src="{{ Str::startsWith($item['image'], ['http', 'https']) ? $item['image'] : asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="w-16 h-16 object-cover rounded">
                            <div class="flex-1">
                                <h3 class="text-sm font-medium text-gray-900">{{ $item['name'] }}</h3>
                                <p class="text-sm text-gray-500">৳{{ number_format($item['price'], 0) }} x {{ $item['quantity'] }}</p>
                                @if($item['order_type'] === 'pre-order')
                                    <span class="inline-block mt-1 px-2 py-1 text-xs bg-yellow-100 text-yellow-800 rounded">Pre-Order</span>
                                @endif
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-medium text-gray-900">৳{{ number_format($item['subtotal'], 0) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6 pt-4 border-t border-gray-200">
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-medium">৳{{ number_format($cartTotal, 0) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Shipping to {{ $shippingLocation['name'] ?? 'Unknown' }}</span>
                            <span class="font-medium">৳{{ number_format($shippingCost, 0) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Delivery Time</span>
                            <span class="font-medium">{{ $deliveryDays }} days</span>
                        </div>
                        <div class="flex justify-between text-base font-bold pt-2 border-t border-gray-200">
                            <span class="text-gray-900">Total</span>
                            <span class="text-gray-900">৳{{ number_format($finalTotal, 0) }}</span>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-8">
                    <p class="text-gray-500">Your cart is empty.</p>
                    <a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-800 mt-2 inline-block">Continue Shopping</a>
                </div>
            @endif
        </div>

        <!-- Checkout Form -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Shipping Information</h2>

            <form wire:submit.prevent="placeOrder">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                        <input type="text" wire:model="name" id="name"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                        <input type="email" wire:model="email" id="email"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number *</label>
                    <input type="text" wire:model="phone" id="phone"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('phone') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address *</label>
                    <textarea wire:model="address" id="address" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                    @error('address') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label for="shippingLocation" class="block text-sm font-medium text-gray-700 mb-1">Choose Your Shipping Area *</label>
                    <select wire:model.live="selectedShippingLocationId" id="shippingLocation"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Shipping Area</option>
                        @foreach($shippingLocations as $location)
                            <option value="{{ $location->id }}">{{ $location->name }} (৳{{ number_format($location->shipping_cost, 0) }})</option>
                        @endforeach
                    </select>
                    @error('selectedShippingLocationId') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-6">
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Order Notes (Optional)</label>
                    <textarea wire:model="notes" id="notes" rows="2"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Any special instructions for your order..."></textarea>
                    @error('notes') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="flex space-x-4">
                    <button type="submit"
                            class="flex-1 bg-blue-600 text-white py-3 rounded-md hover:bg-blue-700 font-medium cursor-pointer"
                            @if(count($cartItems) === 0) disabled @endif>
                        Place Order
                    </button>

                    <a href="{{ route('cart') }}"
                       class="flex-1 bg-gray-100 text-gray-700 py-3 rounded-md hover:bg-gray-200 font-medium text-center">
                        Back to Cart
                    </a>
                </div>
            </form>

            @if (session()->has('error'))
                <div class="mt-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    {{ session('error') }}
                </div>
            @endif
        </div>
    </div>
</div>
