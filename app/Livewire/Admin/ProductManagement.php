<?php

namespace App\Livewire\Admin;

use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

class ProductManagement extends Component
{
    use WithPagination;

    public $search = '';

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function deleteProduct($id)
    {
        $product = Product::find($id);
        if ($product) {
            $product->delete();
            session()->flash('success', 'Product deleted successfully.');
        }
    }

    public function render()
    {
        $query = Product::with('category');

        if ($this->search) {
            $query->where(function($q) {
                $search = $this->search;
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('barcode', 'like', "%{$search}%")
                  ->orWhereHas('category', function($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  });
                
                // Search by exact price or similar price (if numeric)
                if (is_numeric($search)) {
                    $q->orWhere('price', $search)
                      ->orWhere('sale_price', $search)
                      ->orWhereBetween('price', [$search - 5, $search + 5]); // Closest price range (+/- 5)
                }
            });
        }

        $products = $query->latest()->paginate(20);

        return view('livewire.admin.product-management', [
            'products' => $products
        ])->layout('layouts.admin');
    }
}
