<?php

namespace App\Livewire\Admin\Products\Modals;

use App\Models\Product;
use LivewireUI\Modal\ModalComponent;

class GenerateBarcodeModal extends ModalComponent
{
    public $product_id;
    public $quantity = 1;

    public function mount($product_id)
    {
        $this->product_id = $product_id;
    }

    public function generate()
    {
        $this->validate([
            'quantity' => 'required|integer|min:1|max:100',
        ]);

        return redirect()->route('admin.products.barcode', [
            'product' => $this->product_id,
            'qty' => $this->quantity
        ]);
    }

    public function render()
    {
        $product = Product::find($this->product_id);
        return view('livewire.admin.products.modals.generate-barcode-modal', [
            'product' => $product
        ]);
    }
}
