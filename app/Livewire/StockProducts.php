<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use Livewire\Attributes\On;
use Livewire\WithPagination;

class StockProducts extends Component
{
    use WithPagination;

    public $stockType;

    public function mount($stockType)
    {
        $this->stockType = $stockType;
    }

    public function render()
    {
        $query = Product::with('category')
            ->where('is_active', true)
            ->orderBy('created_at', 'desc');

        if ($this->stockType === 'in-stock') {
            $query->where('stock_quantity', '>', 0);
        } else {
            $query->where('stock_quantity', '<=', 0);
        }

        return view('livewire.stock-products', [
            'products' => $query->paginate(12)
        ]);
    }
}
