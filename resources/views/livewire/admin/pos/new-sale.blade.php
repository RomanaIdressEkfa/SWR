<div>
<div class="h-[calc(100vh-4rem)] flex flex-col p-4 space-y-4 print:hidden">
    <div class="flex flex-1 gap-6 min-h-0">
        <!-- Left Panel: Search & Cart -->
        <div class="flex-1 bg-white rounded-2xl shadow-sm border border-gray-100 flex flex-col overflow-hidden">
            <!-- Controls -->
            <div class="p-6 border-b border-gray-100 grid grid-cols-1 md:grid-cols-2 gap-4 shrink-0">
                <!-- Barcode Search -->
                <div class="relative">
                    <input
                        type="text"
                        wire:model.live.debounce.500ms="search"
                        wire:keydown.enter="scanProduct"
                        placeholder="Scan barcode or search product..."
                        class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:border-red-500 focus:ring-0 text-gray-600 placeholder-gray-400 bg-gray-50"
                        autofocus
                    >
                    <svg class="w-5 h-5 text-gray-400 absolute left-3 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                    </svg>

                    @if(!empty($searchResults))
                        <div class="absolute z-50 w-full mt-1 bg-white rounded-xl shadow-lg border border-gray-100 max-h-60 overflow-y-auto">
                            @foreach($searchResults as $product)
                                <div
                                    wire:click="selectProduct({{ $product->id }})"
                                    class="px-4 py-3 hover:bg-gray-50 cursor-pointer flex items-center gap-3 border-b border-gray-50 last:border-0"
                                >
                                    <img src="{{ $product->image ?? 'https://via.placeholder.com/40' }}" class="w-10 h-10 rounded-lg object-cover bg-gray-100" alt="">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $product->name }}</div>
                                        <div class="text-xs text-gray-500">
                                            {{ $product->barcode ? 'Barcode: ' . $product->barcode : '' }}
                                            | Stock: {{ $product->stock_quantity }}
                                        </div>
                                    </div>
                                    <div class="ml-auto text-sm font-semibold text-gray-900">
                                        ৳{{ number_format($product->sale_price > 0 ? $product->sale_price : $product->price, 2) }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Customer Selection -->
                <div class="flex flex-col md:flex-row gap-4">
                    <!-- Customer Type -->
                    <div class="relative flex-1">
                        <select wire:model.live="customerType" class="w-full pl-4 pr-10 py-3 rounded-xl border border-gray-200 focus:border-rose-500 focus:ring-0 text-gray-600 bg-gray-50 appearance-none">
                            <option value="walk-in">Walk-in Customer</option>
                            <option value="online">Online Customer</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>

                    <!-- Customer Search (Optional) -->
                    <div class="flex-1">
                        @if($selectedCustomer)
                            <div class="flex items-center justify-between p-3 bg-green-50 border border-green-200 rounded-xl h-[50px]">
                                <div class="overflow-hidden">
                                    <div class="font-medium text-green-700 truncate">{{ $selectedCustomer->name }}</div>
                                    <div class="text-xs text-green-600 truncate">{{ $selectedCustomer->phone }}</div>
                                </div>
                                <button wire:click="removeCustomer" class="text-green-500 hover:text-green-700 ml-2 shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>
                        @else
                            <div class="relative">
                                <input
                                    type="text"
                                    wire:model.live.debounce.300ms="customerSearch"
                                    placeholder="Search Customer by Name or Phone (Optional)..."
                                    class="w-full pl-4 pr-10 py-3 rounded-xl border border-gray-200 focus:border-rose-500 focus:ring-0 text-gray-600 bg-gray-50"
                                >
                                @if(!empty($customerSearchResults))
                                    <div class="absolute z-50 w-full mt-1 bg-white rounded-xl shadow-lg border border-gray-100 max-h-60 overflow-y-auto">
                                        @foreach($customerSearchResults as $customer)
                                            <div
                                                wire:click="selectCustomer({{ $customer->id }})"
                                                class="px-4 py-3 hover:bg-gray-50 cursor-pointer border-b border-gray-50 last:border-0"
                                            >
                                                <div class="font-medium text-gray-900">{{ $customer->name }}</div>
                                                <div class="text-xs text-gray-500">{{ $customer->phone }}</div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Cart Table -->
            <div class="flex-1 overflow-auto">
                <table class="w-full text-left">
                    <thead class="bg-teal-600 text-white sticky top-0 z-10">
                        <tr>
                            <th class="px-6 py-3 text-sm font-medium">#</th>
                            <th class="px-6 py-3 text-sm font-medium">Product</th>
                            <th class="px-6 py-3 text-sm font-medium">Barcode</th>
                            <th class="px-6 py-3 text-sm font-medium">In Stock</th>
                            <th class="px-6 py-3 text-sm font-medium">Quantity</th>
                            <th class="px-6 py-3 text-sm font-medium">Price</th>
                            <th class="px-6 py-3 text-sm font-medium">Sub Total</th>
                            <th class="px-6 py-3 text-sm font-medium text-right">#</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($cart as $key => $item)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3">
                                        <img src="{{ $item['image'] ?? 'https://via.placeholder.com/40' }}" class="w-10 h-10 rounded-lg object-cover bg-gray-100" alt="">
                                        <span class="text-sm font-medium text-gray-900">{{ $item['name'] }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $item['barcode'] ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs font-medium">{{ $item['stock'] }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-2">
                                        <button wire:click="updateQuantity('{{ $key }}', {{ $item['quantity'] - 1 }})" class="p-1 text-gray-400 hover:text-rose-500 hover:bg-rose-50 rounded transition-colors cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                                        </button>
                                        <input type="number"
                                            value="{{ $item['quantity'] }}"
                                            wire:change="updateQuantity('{{ $key }}', $event.target.value)"
                                            class="w-16 text-center py-1 rounded-md border-gray-200 text-sm focus:border-rose-500 focus:ring-0"
                                        >
                                        <button wire:click="updateQuantity('{{ $key }}', {{ $item['quantity'] + 1 }})" class="p-1 text-gray-400 hover:text-teal-600 hover:bg-teal-50 rounded transition-colors cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        </button>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                    ৳{{ number_format($item['price'], 2) }}
                                </td>
                                <td class="px-6 py-4 text-sm font-medium text-teal-600">
                                    ৳{{ number_format($item['price'] * $item['quantity'], 2) }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <button wire:click="removeFromCart('{{ $key }}')" class="text-rose-400 hover:text-rose-600 p-1 hover:bg-rose-50 rounded transition-colors cursor-pointer">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-20 text-center">
                                    <div class="flex flex-col items-center justify-center space-y-3">
                                        <div class="p-4 bg-gray-50 rounded-full">
                                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                        </div>
                                        <p class="text-gray-500 text-sm">No products added to cart</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Footer Summary -->
            <div class="bg-red-50 border-t border-red-100 p-6 shrink-0">
                <div class="flex flex-col gap-4">
                    <!-- Discount Section -->
                    <div class="flex items-center justify-end gap-4">
                        <div class="flex items-center gap-2">
                            <label class="text-sm font-medium text-gray-700">Discount:</label>
                            <select wire:model.live="discountType" class="rounded-lg border-gray-200 text-sm focus:ring-red-500 focus:border-red-500">
                                <option value="fixed">Fixed (৳)</option>
                                <option value="percentage">%</option>
                            </select>
                            <input
                                type="number"
                                wire:model.live="discountAmount"
                                min="0"
                                step="any"
                                class="w-24 rounded-lg border-gray-200 text-sm focus:ring-red-500 focus:border-red-500 px-2"
                                placeholder="0"
                            >
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-red-800 uppercase tracking-wider mb-1">Total Products</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $this->totalItems }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-red-800 uppercase tracking-wider mb-1">Total Amount</p>
                            @if($this->discountAmount > 0)
                                <p class="text-sm text-gray-500 line-through">৳{{ number_format($this->subtotal, 2) }}</p>
                            @endif
                            <p class="text-3xl font-bold text-gray-900">৳{{ number_format($this->total, 2) }}</p>
                        </div>
                        <div class="flex space-x-3">
                            <button wire:click="resetCart" class="cursor-pointer px-6 py-3 bg-white text-red-500 border border-red-200 rounded-xl font-medium hover:bg-red-50 transition-colors shadow-sm">
                                Reset
                            </button>
                            <button wire:click="completeOrder" class="cursor-pointer px-6 py-3 bg-red-500 text-white rounded-xl font-medium hover:bg-red-600 transition-colors shadow-sm flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Complete Order
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
