<div class="py-12">
    <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">{{ $product ? 'Edit Product' : 'Create New Product' }}</h1>
            <a href="{{ route('admin.products.index') }}" class="flex gap-2 items-center px-4 py-2 font-medium text-gray-700 bg-white rounded-lg border border-gray-300 shadow-sm transition-colors cursor-pointer hover:bg-gray-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to Products
            </a>
        </div>

        @if($errors->any())
            <div class="p-4 mb-6 bg-red-50 rounded-r-lg border-l-4 border-red-500 shadow-sm">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="w-5 h-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">There were {{ $errors->count() }} errors with your submission</h3>
                        <div class="mt-2 text-sm text-red-700">
                            <ul class="pl-5 space-y-1 list-disc">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    <form wire:submit.prevent="save" enctype="multipart/form-data">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                <!-- Left Column -->
                <div class="space-y-8 lg:col-span-2">
                    <!-- Basic Info -->
                    <div class="overflow-hidden bg-white rounded-xl border border-gray-100 shadow-sm">
                        <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                            <h2 class="text-lg font-semibold text-gray-900">Basic Information</h2>
                        </div>
                        <div class="p-6 space-y-6">
                            <div>
                                <label for="name" class="block mb-1 text-sm font-medium text-gray-700">Product Name</label>
                                <input type="text" wire:model="name" id="name" placeholder="e.g. Premium Cotton T-Shirt"
                                       class="block px-4 py-3 w-full rounded-lg border-gray-300 shadow-sm transition-colors focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div>
                                <label for="description" class="block mb-1 text-sm font-medium text-gray-700">Description</label>
                                <textarea wire:model="description" id="description" rows="5" placeholder="Detailed product description..."
                                          class="block px-4 py-3 w-full rounded-lg border-gray-300 shadow-sm transition-colors focus:border-blue-500 focus:ring-blue-500"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Pricing -->
                    @if(!auth()->user()->isStaff())
                    <div class="overflow-hidden bg-white rounded-xl border border-gray-100 shadow-sm">
                        <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                            <h2 class="text-lg font-semibold text-gray-900">Pricing</h2>
                        </div>
                        <div class="grid grid-cols-1 gap-6 p-6 md:grid-cols-3">
                            @if(auth()->user()->can('products.purchase_price.edit'))
                            <div>
                                <label for="purchase_price" class="block mb-1 text-sm font-medium text-gray-700">Purchase Price</label>
                                <div class="relative rounded-md shadow-sm">
                                    <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                                        <span class="text-gray-500 sm:text-sm">৳</span>
                                    </div>
                                    <input type="number" wire:model="purchase_price" id="purchase_price" step="0.01" min="0" placeholder="0.00"
                                           class="block px-4 py-3 pl-8 w-full rounded-lg border-gray-300 transition-colors focus:border-blue-500 focus:ring-blue-500">
                                </div>
                            </div>
                            @elseif(auth()->user()->can('products.purchase_price.show'))
                            <div>
                                <label class="block mb-1 text-sm font-medium text-gray-700">Purchase Price</label>
                                <div class="relative rounded-md shadow-sm">
                                    <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                                        <span class="text-gray-500 sm:text-sm">৳</span>
                                    </div>
                                    <input type="text" value="{{ $purchase_price }}" disabled
                                           class="block px-4 py-3 pl-8 w-full text-gray-500 bg-gray-50 rounded-lg border-gray-300 cursor-not-allowed">
                                </div>
                            </div>
                            @endif

                            <div>
                                <label for="price" class="block mb-1 text-sm font-medium text-gray-700">Regular Price</label>
                                <div class="relative rounded-md shadow-sm">
                                    <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                                        <span class="text-gray-500 sm:text-sm">৳</span>
                                    </div>
                                    <input type="number" wire:model="price" id="price" step="0.01" min="0" placeholder="0.00"
                                           class="block px-4 py-3 pl-8 w-full rounded-lg border-gray-300 transition-colors focus:border-blue-500 focus:ring-blue-500">
                                </div>
                            </div>

                            <div>
                                <label for="sale_price" class="block mb-1 text-sm font-medium text-gray-700">Sale Price</label>
                                <div class="relative rounded-md shadow-sm">
                                    <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                                        <span class="text-gray-500 sm:text-sm">৳</span>
                                    </div>
                                    <input type="number" wire:model="sale_price" id="sale_price" step="0.01" min="0" placeholder="0.00"
                                           class="block px-4 py-3 pl-8 w-full rounded-lg border-gray-300 transition-colors focus:border-blue-500 focus:ring-blue-500">
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Variants -->
                    <div class="overflow-hidden bg-white rounded-xl border border-gray-100 shadow-sm">
                        <div class="flex justify-between items-center p-6 border-b border-gray-100 bg-gray-50/50">
                            <div>
                                <h2 class="text-lg font-semibold text-gray-900">Product Variants</h2>
                                <p class="mt-1 text-sm text-gray-500">Manage color, size, and stock combinations.</p>
                            </div>
                            @if(!auth()->user()->isStaff())
                            <button type="button" wire:click.prevent="addVariant" wire:loading.attr="disabled" wire:loading.class="opacity-50 cursor-not-allowed" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg border border-transparent shadow-sm transition-colors cursor-pointer hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <svg wire:loading.remove target="addVariant" class="mr-2 -ml-1 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                <svg wire:loading target="addVariant" class="mr-2 -ml-1 w-5 h-5 text-white animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span wire:loading.remove target="addVariant">Add Variant</span>
                                <span wire:loading target="addVariant">Adding...</span>
                            </button>
                            @endif
                        </div>
                        <div class="p-6">
                            <div class="overflow-x-auto rounded-lg border border-gray-200">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Color</th>
                                            <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Size</th>
                                            <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Stock</th>
                                            <th class="px-6 py-3 text-xs font-medium tracking-wider text-right text-gray-500 uppercase">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @forelse($variants as $index => $variant)
                                            <tr wire:key="variant-{{ $variant['temp_id'] }}">
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="flex gap-2 items-center">
                                                        <div class="relative flex-grow">
                                                            <select wire:model="variants.{{ $index }}.color" class="block px-4 py-3 w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                                                <option value="">Select Color</option>
                                                                @foreach($colors as $color)
                                                                    <option value="{{ $color->name }}">{{ $color->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <button type="button" wire:click="$dispatch('openModal', { component: 'admin.products.modals.add-color' })" wire:loading.class="opacity-50 cursor-not-allowed" class="p-2 text-blue-600 bg-blue-50 rounded-lg transition-colors cursor-pointer hover:text-blue-800 hover:bg-blue-100" title="Add New Color">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                                        </button>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="flex gap-2 items-center">
                                                        <div class="relative flex-grow">
                                                            <select wire:model="variants.{{ $index }}.size" class="block px-4 py-3 w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                                                <option value="">Select Size</option>
                                                                @foreach($sizes as $size)
                                                                    <option value="{{ $size->name }}">{{ $size->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <button type="button" wire:click="$dispatch('openModal', { component: 'admin.products.modals.add-size' })" wire:loading.class="opacity-50 cursor-not-allowed" class="p-2 text-blue-600 bg-blue-50 rounded-lg transition-colors cursor-pointer hover:text-blue-800 hover:bg-blue-100" title="Add New Size">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                                        </button>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <input type="number" wire:model.live="variants.{{ $index }}.stock_quantity" min="0"
                                                           {{ auth()->user()->isStaff() ? 'disabled' : '' }}
                                                           class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm py-3 px-4 {{ auth()->user()->isStaff() ? 'bg-gray-100 cursor-not-allowed text-gray-500' : '' }}">
                                                </td>
                                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                                    @if(!auth()->user()->isStaff())
                                                    <button type="button" wire:click.prevent="removeVariant({{ $index }})" class="p-2 text-red-600 rounded-lg transition-colors cursor-pointer hover:text-red-900 hover:bg-red-50">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    </button>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                                                    <div class="flex flex-col justify-center items-center">
                                                        <svg class="mb-3 w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                                        <p class="text-base font-medium text-gray-900">No variants added</p>
                                                        <p class="mt-1 text-sm text-gray-500">Add variants to track stock by color and size.</p>
                                                        <button type="button" wire:click.prevent="addVariant" class="mt-4 font-medium text-blue-600 cursor-pointer hover:text-blue-800 hover:underline">
                                                            Add your first variant
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-8">
                    <!-- Status & Organization -->
                    <div class="overflow-hidden bg-white rounded-xl border border-gray-100 shadow-sm">
                        <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                            <h2 class="text-lg font-semibold text-gray-900">Organization</h2>
                        </div>
                        <div class="p-6 space-y-6">
                            <div>
                                <label for="category_id" class="block mb-1 text-sm font-medium text-gray-700">Category</label>
                                <select wire:model="category_id" id="category_id"
                                        class="block px-4 py-3 w-full rounded-lg border-gray-300 shadow-sm transition-colors focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="stock_quantity" class="block mb-1 text-sm font-medium text-gray-700">Global Stock</label>
                                <input type="number" wire:model="stock_quantity" id="stock_quantity" min="0"
                                       {{ auth()->user()->isStaff() ? 'disabled' : '' }}
                                       class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors py-3 px-4 {{ auth()->user()->isStaff() ? 'bg-gray-100 cursor-not-allowed text-gray-500' : '' }}">
                                <p class="mt-2 text-xs text-gray-500">Fallback stock quantity if no variants are defined.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Media -->
                    <div class="overflow-hidden bg-white rounded-xl border border-gray-100 shadow-sm">
                        <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                            <h2 class="text-lg font-semibold text-gray-900">Media</h2>
                        </div>
                        <div class="p-6">
                            <label class="block mb-2 text-sm font-medium text-gray-700">Product Images</label>

                            <div class="mt-1">
                                <label for="file-upload-{{ $iteration }}" class="flex relative justify-center px-6 pt-5 pb-6 w-full bg-white rounded-lg border-2 border-gray-300 border-dashed transition-colors cursor-pointer hover:border-blue-400">
                                    <div wire:loading.remove wire:target="temporaryImages" class="space-y-1 text-center pointer-events-none">
                                        <svg class="mx-auto w-12 h-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <div class="flex justify-center text-sm text-gray-600">
                                            <span class="relative font-medium text-blue-600 bg-white rounded-md hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                                <span>Click to upload</span>
                                            </span>
                                            <p class="pl-1">or drag and drop</p>
                                        </div>
                                        <p class="text-xs text-gray-500">PNG, JPG, GIF up to 2MB</p>
                                    </div>
                                    <div wire:loading wire:target="temporaryImages" class="flex absolute inset-0 z-10 flex-col justify-center items-center bg-white bg-opacity-90">
                                        <svg class="mb-2 w-10 h-10 text-blue-600 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <p class="text-sm font-medium text-blue-600">Uploading image...</p>
                                    </div>
                                    <input id="file-upload-{{ $iteration }}" wire:model="temporaryImages" type="file" class="sr-only" multiple accept="image/*">
                                </label>
                            </div>

                            <!-- Image Preview Grid -->
                            <div class="grid grid-cols-3 gap-4 mt-6">
                                <!-- Existing Images -->
                                @foreach($existingImages as $index => $img)
                                    <div class="overflow-hidden relative bg-gray-100 rounded-lg border-2 border-gray-300 shadow-sm aspect-square group">
                                        <img src="{{ Str::startsWith($img, ['http', 'https', '/']) ? $img : asset($img) }}" class="object-cover w-full h-full">
                                        <button type="button" wire:click.prevent="removeImage({{ $index }})" class="absolute top-2 right-2 p-1 text-white bg-red-500 rounded-full shadow-md opacity-0 transition-opacity cursor-pointer group-hover:opacity-100 hover:bg-red-600 focus:outline-none">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </div>
                                @endforeach

                                <!-- New Uploads Preview -->
                                @foreach($newImages as $index => $img)
                                    <div class="overflow-hidden relative bg-gray-100 rounded-lg border-2 border-gray-300 shadow-sm aspect-square group">
                                        <img src="{{ $img->temporaryUrl() }}" class="object-cover w-full h-full">
                                        <button type="button" wire:click.prevent="removeNewImage({{ $index }})" class="absolute top-2 right-2 p-1 text-white bg-red-500 rounded-full shadow-md opacity-0 transition-opacity cursor-pointer group-hover:opacity-100 hover:bg-red-600 focus:outline-none">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col gap-4">
                        <button type="submit" wire:loading.attr="disabled" wire:loading.class="opacity-50 cursor-not-allowed" class="flex justify-center px-4 py-3 w-full text-sm font-medium text-white bg-blue-600 rounded-lg border border-transparent shadow-sm transition-colors cursor-pointer hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <span wire:loading.remove target="save">{{ $product ? 'Update Product' : 'Create Product' }}</span>
                            <span wire:loading target="save" class="flex items-center">
                                <svg class="mr-2 -ml-1 w-5 h-5 text-white animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                {{ $product ? 'Updating...' : 'Creating...' }}
                            </span>
                        </button>
                        <a href="{{ route('admin.products.index') }}" class="flex justify-center px-4 py-3 w-full text-sm font-medium text-gray-700 bg-white rounded-lg border border-gray-300 shadow-sm transition-colors cursor-pointer hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Cancel
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>

</div>
