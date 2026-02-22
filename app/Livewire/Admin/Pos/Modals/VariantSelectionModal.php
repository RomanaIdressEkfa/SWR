<?php

namespace App\Livewire\Admin\Pos\Modals;

use App\Models\Product;
use LivewireUI\Modal\ModalComponent;

class VariantSelectionModal extends ModalComponent
{
    public $product;
    public $availableSizes = [];
    public $availableColors = [];
    public $variantSize = '';
    public $variantColor = '';

    public function mount($productId)
    {
        $this->product = Product::with('variants')->find($productId);

        if ($this->product) {
            $this->availableSizes = $this->product->getAvailableSizes();
            $this->availableColors = $this->product->getAvailableColors();
        }
    }

    public static function modalMaxWidth(): string
    {
        return 'lg';
    }

    public function isSizeAvailable($size)
    {
        // If product has variants, check stock based on selected color
        if ($this->product->variants->count() > 0) {
            $query = $this->product->variants->where('size', $size);

            if ($this->variantColor) {
                $query = $query->where('color', $this->variantColor);
            }

            return $query->sum('stock_quantity') > 0;
        }

        // No variants (flat product), check main stock
        return $this->product->stock_quantity > 0;
    }

    public function isColorAvailable($color)
    {
        // If product has variants, check stock based on selected size
        if ($this->product->variants->count() > 0) {
            $query = $this->product->variants->where('color', $color);

            if ($this->variantSize) {
                $query = $query->where('size', $this->variantSize);
            }

            return $query->sum('stock_quantity') > 0;
        }

        // No variants (flat product), check main stock
        return $this->product->stock_quantity > 0;
    }

    public function updatedVariantSize()
    {
        // If the currently selected color is not available with this new size, deselect it
        if ($this->variantColor && !$this->isColorAvailable($this->variantColor)) {
            $this->variantColor = '';
        }
    }

    public function updatedVariantColor()
    {
        // If the currently selected size is not available with this new color, deselect it
        if ($this->variantSize && !$this->isSizeAvailable($this->variantSize)) {
            $this->variantSize = '';
        }
    }

    public function toggleSize($size)
    {
        if ($this->variantSize === $size) {
            $this->variantSize = '';
        } else {
            $this->variantSize = $size;
        }
        $this->updatedVariantSize();
    }

    public function toggleColor($color)
    {
        if ($this->variantColor === $color) {
            $this->variantColor = '';
        } else {
            $this->variantColor = $color;
        }
        $this->updatedVariantColor();
    }

    public function addVariantToCart()
    {
        if (!$this->product) return;

        // Validation
        if (!empty($this->availableSizes) && empty($this->variantSize)) {
            $this->dispatch('toast', message: 'Please select a size', type: 'error');
            return;
        }
        if (!empty($this->availableColors) && empty($this->variantColor)) {
            $this->dispatch('toast', message: 'Please select a color', type: 'error');
            return;
        }

        // Check stock availability
        $hasStock = true;
        if ($this->product->variants->count() > 0) {
            $query = $this->product->variants;
            if ($this->variantSize) $query = $query->where('size', $this->variantSize);
            if ($this->variantColor) $query = $query->where('color', $this->variantColor);
            $hasStock = $query->sum('stock_quantity') > 0;
        } else {
            $hasStock = $this->product->stock_quantity > 0;
        }

        if (!$hasStock) {
            $this->dispatch('toast', message: 'Selected variation is out of stock', type: 'error');
            return;
        }

        // Dispatch event to parent component (NewSale) to add item
        $this->dispatch('addVariantToCart',
            productId: $this->product->id,
            size: $this->variantSize ?: null,
            color: $this->variantColor ?: null
        );

        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.admin.pos.modals.variant-selection-modal');
    }
}
