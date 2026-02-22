@extends('layouts.app')

@section('content')
@php
    $gallery = $product->images ?? [];
    if (empty($gallery) && $product->image) {
        $gallery = [$product->image];
    }
    // Ensure all are full URLs
    $gallery = array_map(fn($img) => asset($img), $gallery);

    $colors = $product->getAvailableColors();
    $sizes = $product->getAvailableSizes();
@endphp

<div x-data="{
    quantity: 1,
    selectedColor: null,
    selectedSize: null,
    mainImage: '{{ Str::startsWith($gallery[0] ?? $product->image, ['http', 'https']) ? ($gallery[0] ?? $product->image) : asset('storage/' . ($gallery[0] ?? $product->image)) }}',
    images: {{ json_encode($gallery) }},
    colors: {{ json_encode($colors) }},
    sizes: {{ json_encode($sizes) }},
    variants: {{ $product->variants->map(fn($v) => ['id' => $v->id, 'color' => $v->color, 'size' => $v->size, 'stock_quantity' => $v->stock_quantity])->toJson() }},
    productStock: {{ $product->stock_quantity }},

    get currentStock() {
        if (this.variants.length > 0) {
            let hasColors = this.colors.length > 0;
            let hasSizes = this.sizes.length > 0;

            if ((hasColors && !this.selectedColor) || (hasSizes && !this.selectedSize)) {
                return 0;
            }

            let variant = this.variants.find(v =>
                (!hasColors || v.color === this.selectedColor) &&
                (!hasSizes || v.size === this.selectedSize)
            );

            return variant ? variant.stock_quantity : 0;
        }
        return this.productStock;
    },

    get isOutOfStock() {
        if (this.variants.length > 0) {
            let hasColors = this.colors.length > 0;
            let hasSizes = this.sizes.length > 0;
            if ((hasColors && !this.selectedColor) || (hasSizes && !this.selectedSize)) {
                return false;
            }
        }
        return this.currentStock <= 0;
    },

    get isSelectionComplete() {
        if (this.variants.length > 0) {
            let hasColors = this.colors.length > 0;
            let hasSizes = this.sizes.length > 0;
            if ((hasColors && !this.selectedColor) || (hasSizes && !this.selectedSize)) {
                return false;
            }
        }
        return true;
    },

    addToCart() {
        if (!this.isSelectionComplete) return;

        if (this.isOutOfStock) {
            Livewire.dispatch('preOrder', {
                productId: {{ $product->id }},
                quantity: this.quantity,
                color: this.selectedColor,
                size: this.selectedSize
            });
        } else {
            Livewire.dispatch('addToCart', {
                productId: {{ $product->id }},
                quantity: this.quantity,
                color: this.selectedColor,
                size: this.selectedSize
            });
        }
    },
    buyNow() {
        if (!this.isSelectionComplete) return;

        Livewire.dispatch('buyNow', {
            productId: {{ $product->id }},
            quantity: this.quantity,
            color: this.selectedColor,
            size: this.selectedSize
        });
    }
}" class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 py-12">

    <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
        <!-- Left Column: Images -->
        <div class="space-y-4 md:col-span-1">
            <!-- Main Image -->
            <div class="aspect-[3/4] rounded-lg overflow-hidden bg-gray-100 relative">
                <img :src="mainImage" alt="{{ $product->name }}" class="w-full h-full object-cover">
            </div>

            <!-- Thumbnail Strip -->
            <div class="flex gap-4 overflow-x-auto pb-2">
                <template x-for="img in images" :key="img">
                    <button
                        @click="mainImage = img"
                        class="w-20 h-20 rounded-lg overflow-hidden border-2 flex-shrink-0 transition-all"
                        :class="mainImage === img ? 'border-black' : 'border-transparent hover:border-gray-300'"
                    >
                        <img :src="img" class="w-full h-full object-cover">
                    </button>
                </template>
            </div>
        </div>

        <!-- Right Column: Details -->
        <div class="flex flex-col pt-4 md:col-span-2">
            <!-- Title -->
            <h1 class="text-3xl font-bold text-black mb-4">{{ $product->name }}</h1>

            <!-- Badges -->
            <div class="flex items-center gap-3 mb-6">
                @if($product->stock_quantity > 0 || $product->variants->sum('stock_quantity') > 0)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700 border border-green-200">
                        In Stock
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-[#FFF4E5] text-[#FF9500] border border-[#FFE0B2]">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Out of Stock
                    </span>
                @endif

                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-[#F3E5F5] text-[#9C27B0] border border-[#E1BEE7]">
                    Category: {{ $product->category->name }}
                </span>
            </div>

            <!-- Price -->
            <div class="text-2xl font-bold text-red-600 mb-6">
                {{ number_format($product->price, 0) }} BDT
            </div>

            <!-- Description -->
            <div class="text-gray-700 mb-8 leading-relaxed">
                {{ $product->description }}
            </div>

            <!-- Admin Stock Visibility -->
            @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isEmployee()))
                <div class="mb-6 p-4 bg-gray-50 rounded-lg border border-gray-200">
                    <div class="flex items-center gap-2 mb-1">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-sm font-bold text-gray-700">Admin Stock Info</span>
                    </div>
                    <div class="text-sm text-gray-600">
                        Available Stock: <span class="font-mono font-bold text-gray-900" x-text="currentStock"></span>
                        <span x-show="!selectedColor && !selectedSize && (colors.length > 0 || sizes.length > 0)" class="text-gray-400 italic ml-2">
                            (Select variant to see specific stock)
                        </span>
                    </div>
                </div>
            @endif

            <!-- Attributes -->
            <div class="space-y-6 mb-8">
                <!-- Color -->
                <template x-if="colors.length > 0">
                    <div class="flex items-center">
                        <span class="w-16 font-bold text-black">Color:</span>
                        <div class="flex flex-wrap gap-2">
                            <template x-for="color in colors" :key="color">
                                <button
                                    @click="selectedColor = color"
                                    class="px-4 py-1.5 rounded-full text-sm border transition-all"
                                    :class="selectedColor === color ? 'bg-black text-white border-black' : 'bg-gray-100 text-gray-700 border-gray-200 hover:bg-gray-200'"
                                    x-text="color"
                                ></button>
                            </template>
                        </div>
                    </div>
                </template>

                <!-- Size -->
                <template x-if="sizes.length > 0">
                    <div class="flex items-center">
                        <span class="w-16 font-bold text-black">Size:</span>
                        <div class="flex flex-wrap gap-2">
                            <template x-for="size in sizes" :key="size">
                                <button
                                    @click="selectedSize = size"
                                    class="px-4 py-1.5 rounded-full text-sm border transition-all"
                                    :class="selectedSize === size ? 'bg-black text-white border-black' : 'bg-gray-100 text-gray-700 border-gray-200 hover:bg-gray-200'"
                                    x-text="size"
                                ></button>
                            </template>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Actions -->
            <div class="flex gap-4 mb-8">
                <button
                    @click="addToCart()"
                    :disabled="!isSelectionComplete"
                    class="flex-1 px-8 py-3 rounded-lg font-bold shadow-sm transition-all flex items-center justify-center gap-2 text-white"
                    :class="!isSelectionComplete ? 'bg-gray-400 cursor-not-allowed' : (isOutOfStock ? 'bg-orange-500 hover:bg-orange-600 cursor-pointer' : 'bg-red-600 hover:bg-red-700 cursor-pointer')"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="!isOutOfStock">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="isOutOfStock">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span x-text="isOutOfStock ? 'Pre-order Now' : 'Add to Cart'"></span>
                </button>

                <button
                    @click="buyNow()"
                    :disabled="!isSelectionComplete"
                    class="flex-1 px-8 py-3 rounded-lg font-bold shadow-sm transition-all text-white"
                    :class="!isSelectionComplete ? 'bg-gray-400 cursor-not-allowed' : 'bg-black hover:bg-gray-800 cursor-pointer'"
                    x-show="!isOutOfStock"
                >
                    Buy Now
                </button>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
        <div class="mt-24">
            <h2 class="text-3xl font-bold text-gray-900 mb-10">Related Products</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($relatedProducts as $relatedProduct)
                    <x-product-card :product="$relatedProduct" />
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
