<?php

namespace App\Livewire\Admin\Pos\Modals;

use App\Models\Order;
use LivewireUI\Modal\ModalComponent;

class InvoiceModal extends ModalComponent
{
    public $orderId;
    public $order;

    public function mount($orderId)
    {
        $this->orderId = $orderId;
        $this->order = Order::with(['orderItems.product', 'user'])->findOrFail($orderId);
    }

    public static function modalMaxWidth(): string
    {
        return '2xl';
    }

    public function render()
    {
        return view('livewire.admin.pos.modals.invoice-modal');
    }
}
