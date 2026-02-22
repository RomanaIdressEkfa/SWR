@props(['product'])

<div x-data class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 border border-gray-100 flex flex-col h-full relative">
    <a href="{{ route('products.show', $product) }}" wire:navigate class="absolute inset-0 z-0"></a>
    <!-- Image Container -->
    <div class="relative aspect-square overflow-hidden bg-gray-50">
        <img
            src="{{ Str::startsWith($product->image, ['http', 'https', '/']) ? $product->image : asset($product->image) }}"
            alt="{{ $product->name }}"
            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
        >
    </div>

    <!-- Product Details -->
    <div class="p-4 flex flex-col flex-grow">
        <h3 class="text-gray-800 font-medium text-lg mb-3 line-clamp-1 group-hover:text-rose-500 transition-colors">
            {{ $product->name }}
        </h3>

        <!-- Badges -->
        <div class="flex items-center gap-2 mb-4">
            <!-- Stock Status -->
            @if($product->stock_quantity > 0)
                <span class="inline-flex items-center px-2 py-1 rounded text-[10px] font-bold border border-green-200 text-green-600 bg-green-50">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    In Stock
                </span>
            @else
                <span class="inline-flex items-center px-2 py-1 rounded text-[10px] font-bold border border-red-200 text-red-600 bg-red-50">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Out of Stock
                </span>
            @endif

            <!-- Category -->
            <span class="inline-flex items-center px-2 py-1 rounded text-[10px] font-bold border border-purple-200 text-purple-600 bg-purple-50">
                Category: {{ $product->category->name }}
            </span>
        </div>

        <!-- Footer: Price and Button -->
        <div class="mt-auto flex flex-col gap-3">
            <div class="flex items-center gap-2">
                @if($product->sale_price)
                    <div class="text-xl font-bold text-rose-500">
                        <span class="mr-1">৳</span>
                        <span>{{ number_format($product->sale_price, 0) }}</span>
                    </div>
                    <div class="text-sm text-gray-400 line-through">
                        <span class="mr-1">৳</span>
                        <span>{{ number_format($product->price, 0) }}</span>
                    </div>
                @else
                    <div class="text-xl font-bold text-rose-500">
                        <span class="mr-1">৳</span>
                        <span>{{ number_format($product->price, 0) }}</span>
                    </div>
                @endif
            </div>

            <div class="flex gap-2 w-full relative z-10">
                @if($product->stock_quantity > 0)
                    <button
                        @click.stop="window.Livewire.dispatch('addToCart', { productId: {{ $product->id }} })"
                        class="flex-1 flex items-center justify-center gap-2 px-3 py-2 bg-gray-900 hover:bg-gray-800 text-white rounded-lg text-sm font-bold transition-colors shadow-sm cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Add
                    </button>
                    <button
                        @click.stop="window.Livewire.dispatch('buyNow', { productId: {{ $product->id }} })"
                        class="flex-1 flex items-center justify-center gap-2 px-3 py-2 bg-rose-500 hover:bg-rose-600 text-white rounded-lg text-sm font-bold transition-colors shadow-sm cursor-pointer"
                    >
                        Buy Now
                    </button>
                @else
                    <button
                        @click.stop="window.Livewire.dispatch('buyNow', { productId: {{ $product->id }} })"
                        class="w-full flex items-center justify-center gap-2 px-4 py-2 border border-rose-500 text-rose-500 hover:bg-rose-50 rounded-lg text-sm font-bold transition-colors shadow-sm cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Pre Order
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>
