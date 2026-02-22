<div class="bg-white rounded-lg shadow-xl overflow-hidden max-h-[90vh] flex flex-col">
    <!-- Header -->
    <div class="px-6 py-4 bg-gray-50 border-b border-gray-100 flex justify-between items-center flex-shrink-0">
        <h2 class="text-xl font-bold text-gray-800">Product Details</h2>
        <button wire:click="$dispatch('closeModal')" class="text-gray-400 hover:text-gray-600 transition-colors cursor-pointer">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Content -->
    <div class="p-6 overflow-y-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Image Section -->
            <div class="space-y-4">
                <div class="aspect-square bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                    <img src="{{ Str::startsWith($product->image, ['http', 'https', '/']) ? $product->image : asset('storage/' . $product->image) }}"
                         alt="{{ $product->name }}"
                         class="w-full h-full object-cover">
                </div>
                @if($product->images && count($product->images) > 0)
                    <div class="grid grid-cols-4 gap-2">
                        @foreach($product->images as $img)
                            <div class="aspect-square bg-gray-100 rounded-md overflow-hidden border border-gray-200">
                                <img src="{{ Str::startsWith($img, ['http', 'https', '/']) ? $img : asset('storage/' . $img) }}"
                                     class="w-full h-full object-cover">
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Details Section -->
            <div class="space-y-6">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">{{ $product->name }}</h3>

                    <div class="overflow-hidden border border-gray-200 rounded-lg">
                        <table class="min-w-full divide-y divide-gray-200">
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-500 bg-gray-50 w-1/3">Barcode</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 font-mono">#{{ $product->barcode ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-500 bg-gray-50">Category</td>
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $product->category->name }}</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-500 bg-gray-50">Status</td>
                                    <td class="px-4 py-3 text-sm">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $product->stock_quantity > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $product->stock_quantity > 0 ? 'In Stock' : 'Out of Stock' }}
                                        </span>
                                    </td>
                                </tr>

                                @if(auth()->user()->can('products.purchase_price.show') || auth()->user()->can('products.purchase_price.edit'))
                                <tr>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-500 bg-gray-50">Purchase Price</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 font-semibold">৳{{ number_format($product->purchase_price, 2) }}</td>
                                </tr>
                                @endif

                                <tr>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-500 bg-gray-50">Regular Price</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 font-semibold">৳{{ number_format($product->price, 2) }}</td>
                                </tr>

                                @if($product->sale_price)
                                <tr>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-500 bg-gray-50">Sale Price</td>
                                    <td class="px-4 py-3 text-sm text-rose-600 font-bold">৳{{ number_format($product->sale_price, 2) }}</td>
                                </tr>
                                @endif

                                <tr>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-500 bg-gray-50">Stock Quantity</td>
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $product->stock_quantity }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-900 mb-2">Description</h4>
                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                        <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-line">{{ $product->description }}</p>
                    </div>
                </div>

                <!-- Variants Table -->
                @if($product->variants->count() > 0)
                    <div>
                        <h4 class="text-sm font-medium text-gray-900 mb-2">Variants</h4>
                        <div class="overflow-hidden border border-gray-200 rounded-lg">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Color</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Size</th>
                                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Stock</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($product->variants as $variant)
                                        <tr>
                                            <td class="px-4 py-2 text-sm text-gray-900">{{ $variant->color ?? '-' }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-900">{{ $variant->size ?? '-' }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-900 text-right">{{ $variant->stock_quantity }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end">
        <button wire:click="$dispatch('closeModal')" class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition-colors shadow-sm cursor-pointer">
            Close
        </button>
    </div>
</div>
