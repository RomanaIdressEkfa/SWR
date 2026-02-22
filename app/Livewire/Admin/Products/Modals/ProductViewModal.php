<?php

namespace App\Livewire\Admin\Products\Modals;

use App\Models\Product;
use LivewireUI\Modal\ModalComponent;

class ProductViewModal extends ModalComponent
{
    public Product $product;

    public function mount(Product $product)
    {
        $this->product = $product;
    }

    public static function modalMaxWidth(): string
    {
        return '2xl';
    }

    public function render()
    {
        return view('livewire.admin.products.modals.product-view-modal');
    }
}
