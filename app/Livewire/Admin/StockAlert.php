<?php

namespace App\Livewire\Admin;

use App\Models\Product;
use App\Models\ProductVariant;
use Livewire\Component;
use Livewire\WithPagination;

class StockAlert extends Component
{
    use WithPagination;

    public $threshold = 5;
    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        // Get Products with low global stock OR low variant stock
        // This is a bit complex to paginate perfectly if we mix them,
        // but let's focus on listing Products that have issues.

        $products = Product::query()
            ->with(['category', 'variants'])
            ->where(function($q) {
                // Check global stock if no variants (or even if variants, maybe display main?)
                // Usually if variants exist, global stock is ignored or sum.
                // Let's check both scenarios.
                $q->where('stock_quantity', '<=', $this->threshold)
                  ->orWhereHas('variants', function($v) {
                      $v->where('stock_quantity', '<=', $this->threshold);
                  });
            })
            ->when($this->search, function($q) {
                $q->where('name', 'like', '%'.$this->search.'%');
            })
            ->orderBy('stock_quantity', 'asc')
            ->paginate(15);

        return view('livewire.admin.stock-alert', [
            'products' => $products
        ])->layout('layouts.admin');
    }
}
