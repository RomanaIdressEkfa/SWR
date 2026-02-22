<?php

namespace App\Livewire\Home;

use Livewire\Component;
use App\Models\Product;
use App\Models\Setting;

class ProductSection extends Component
{
    public $type; // 'best_selling' or 'most_viewed'

    public function mount($type = 'most_viewed')
    {
        $this->type = $type;
    }

    public function render()
    {
        $limit = Setting::where('key', 'homepage_product_limit')->value('value') ?? 4;

        $query = Product::with('category')
            ->where('is_active', true);

        if ($this->type === 'best_selling') {
            $query->orderBy('total_sold', 'desc');
        } elseif ($this->type === 'most_viewed') {
            $query->orderBy('views', 'desc');
        } else {
            $query->latest();
        }

        $products = $query->limit($limit)->get();

        return view('livewire.home.product-section', [
            'products' => $products
        ]);
    }
}
