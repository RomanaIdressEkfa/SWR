<?php

namespace App\Livewire\Admin\Pos;

use App\Models\Order;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

#[Layout('layouts.admin')]
class History extends Component
{
    use WithPagination;

    public $search = '';

    public function updateStatus($orderId, $status)
    {
        $order = Order::find($orderId);
        if ($order) {
            $validStatuses = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'completed', 'cancelled', 'returned'];
            if (in_array($status, $validStatuses)) {
                $order->update(['status' => $status]);
                session()->flash('success', 'Order status updated successfully');
            }
        }
    }

    public function render()
    {
        $orders = Order::with('orderItems')
            ->where('source', 'pos')
            ->when($this->search, function ($query) {
                $query->where('id', 'like', '%' . $this->search . '%')
                    ->orWhere('customer_name', 'like', '%' . $this->search . '%')
                    ->orWhere('customer_phone', 'like', '%' . $this->search . '%')
                    ->orWhere('total_amount', 'like', '%' . $this->search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.admin.pos.history', compact('orders'));
    }
}
