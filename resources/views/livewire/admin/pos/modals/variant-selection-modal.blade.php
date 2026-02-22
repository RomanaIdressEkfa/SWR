<div class="overflow-hidden bg-white rounded-lg shadow-xl transition-all transform sm:max-w-lg sm:w-full">
    <div class="px-4 pt-5 pb-4 bg-white sm:p-6 sm:pb-4">
        <div class="sm:flex sm:items-start">
            <div class="mt-3 w-full text-center sm:mt-0 sm:ml-4 sm:text-left">
                <h3 class="text-lg font-medium leading-6 text-gray-900" id="modal-title">
                    Select Options for {{ $product->name }}
                </h3>

                <div class="mt-4 space-y-6">
                    @if(!empty($availableSizes))
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">Size</label>
                        <div class="flex flex-wrap gap-2">
                            @foreach($availableSizes as $size)
                                @php
                                    $isAvailable = $this->isSizeAvailable($size);
                                    $isSelected = $variantSize === $size;
                                @endphp
                                <button
                                    type="button"
                                    wire:click="toggleSize('{{ $size }}')"
                                    @if(!$isAvailable && !$isSelected) disabled @endif
                                    class="px-4 py-2 text-sm font-medium rounded-md border shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 cursor-pointer transition-colors
                                    {{ $isSelected
                                        ? 'bg-red-600 text-white border-red-600 hover:bg-red-700'
                                        : ($isAvailable
                                            ? 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50'
                                            : 'bg-gray-100 text-gray-400 border-gray-200 cursor-not-allowed opacity-60')
                                    }}"
                                >
                                    {{ $size }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if(!empty($availableColors))
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">Color</label>
                        <div class="flex flex-wrap gap-2">
                            @foreach($availableColors as $color)
                                @php
                                    $isAvailable = $this->isColorAvailable($color);
                                    $isSelected = $variantColor === $color;
                                @endphp
                                <button
                                    type="button"
                                    wire:click="toggleColor('{{ $color }}')"
                                    @if(!$isAvailable && !$isSelected) disabled @endif
                                    class="px-4 py-2 text-sm font-medium rounded-md border shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 cursor-pointer transition-colors
                                    {{ $isSelected
                                        ? 'bg-red-600 text-white border-red-600 hover:bg-red-700'
                                        : ($isAvailable
                                            ? 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50'
                                            : 'bg-gray-100 text-gray-400 border-gray-200 cursor-not-allowed opacity-60')
                                    }}"
                                >
                                    {{ $color }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="gap-2 px-4 py-3 bg-gray-50 sm:px-6 sm:flex sm:flex-row-reverse">
        <button type="button" wire:click="addVariantToCart" class="inline-flex justify-center px-4 py-2 w-full text-base font-medium text-white bg-red-600 rounded-md border border-transparent shadow-sm cursor-pointer hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
            Add to Order
        </button>
        <button type="button" wire:click="$dispatch('closeModal')" class="inline-flex justify-center px-4 py-2 mt-3 w-full text-base font-medium text-gray-700 bg-white rounded-md border border-gray-300 shadow-sm cursor-pointer hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
            Cancel
        </button>
    </div>
</div>
