<div class="p-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-medium text-gray-900">Generate Barcode</h2>
        <button wire:click="$dispatch('closeModal')" class="text-gray-400 hover:text-gray-500 cursor-pointer">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <div class="mb-6">
        <p class="text-sm text-gray-500 mb-4">
            Generate printable barcodes for <span class="font-medium text-gray-900">{{ $product->name }}</span>.
        </p>

        <div class="space-y-4">
            <div>
                <label for="quantity" class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                <input type="number" id="quantity" wire:model="quantity" min="1" max="100" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500 transition-colors duration-200">
                @error('quantity') <span class="text-red-600 text-sm mt-1">{{ $message }}</span> @enderror
            </div>
        </div>
    </div>

    <div class="flex justify-end gap-3">
        <button wire:click="$dispatch('closeModal')" class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition-colors cursor-pointer">
            Cancel
        </button>
        <button wire:click="generate" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium transition-colors cursor-pointer">
            Generate & Print
        </button>
    </div>
</div>
