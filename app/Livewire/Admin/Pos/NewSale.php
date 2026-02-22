<?php

namespace App\Livewire\Admin\Pos;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Str;

#[Layout('layouts.admin')]
class NewSale extends Component
{
    public $search = '';
    public $searchResults = [];
    public $cart = [];

    // Customer Management
    public $customerType = 'walk-in'; // walk-in, online
    public $customerSearch = '';
    public $customerSearchResults = [];
    public $selectedCustomerId = null;
    public $selectedCustomer = null;

    public $discountType = 'fixed'; // fixed or percentage
    public $discountAmount = 0;

    protected $listeners = ['addVariantToCart'];

    public function mount()
    {
        // Initial setup
    }

    public function updatedCustomerSearch($value)
    {
        if (strlen($value) >= 1) {
            $this->customerSearchResults = User::where('user_type', 'customer')
                ->where(function($query) use ($value) {
                    $query->where('name', 'like', '%' . $value . '%')
                          ->orWhere('phone', 'like', '%' . $value . '%');
                })
                ->take(5)
                ->get();
        } else {
            $this->customerSearchResults = [];
        }
    }

    public function selectCustomer($id)
    {
        $customer = User::find($id);
        if ($customer) {
            $this->selectedCustomerId = $customer->id;
            $this->selectedCustomer = $customer;
            $this->customerSearch = '';
            $this->customerSearchResults = [];
        }
    }

    public function removeCustomer()
    {
        $this->selectedCustomerId = null;
        $this->selectedCustomer = null;
        $this->customerSearch = '';
    }

    public function updatedSearch($value)
    {
        if (empty($value)) {
            $this->searchResults = [];
            return;
        }

        $this->searchResults = Product::where('name', 'like', '%' . $value . '%')
            ->orWhere('barcode', 'like', '%' . $value . '%')
            ->take(10)
            ->get();
    }

    // Method to handle "Enter" key on search input
    public function scanProduct()
    {
        if (empty($this->search)) return;

        // Exact barcode match has priority
        $product = Product::where('barcode', $this->search)->first();

        if ($product) {
            $this->selectProduct($product->id);
            return;
        }

        // If not exact barcode, check if we have search results
        if (count($this->searchResults) > 0) {
            // If exactly one result, add it
            if (count($this->searchResults) == 1) {
                $this->selectProduct($this->searchResults[0]->id);
            }
            // If multiple, maybe do nothing and let user pick?
            // For safety, if multiple results, do nothing (user must select).
            return;
        }

        // Fallback exact name search
        $product = Product::where('name', $this->search)->first();
        if ($product) {
            $this->selectProduct($product->id);
        } else {
            $this->dispatch('toast', message: 'Product not found', type: 'error');
        }
    }

    public function selectProduct($productId)
    {
        $product = Product::find($productId);
        if (!$product) return;

        // Check if product has variants
        if ($product->variants()->count() > 0) {
            $this->dispatch('openModal', component: 'admin.pos.modals.variant-selection-modal', arguments: ['productId' => $product->id]);

            // Clear search but keep results if needed? No, standard behavior clears.
            $this->search = '';
            $this->searchResults = [];
        } else {
            $this->addToCart($productId);
            $this->search = '';
            $this->searchResults = [];
        }
    }

    public function addVariantToCart($productId, $size, $color)
    {
        $this->addToCart($productId, $size, $color);
    }

    public function addToCart($productId, $size = null, $color = null)
    {
        $product = Product::find($productId);
        if (!$product) return;

        // Determine unique cart key
        $key = $product->id;
        if ($size || $color) {
            $key .= '-' . ($size ?? 'NA') . '-' . ($color ?? 'NA');
        }

        // Check stock
        $stockAvailable = 0;
        if ($size || $color) {
            $variant = $product->variants()
                ->when($size, fn($q) => $q->where('size', $size))
                ->when($color, fn($q) => $q->where('color', $color))
                ->first();

            if ($variant) {
                $stockAvailable = $variant->stock_quantity;
            } else {
                $stockAvailable = 0;
            }
        } else {
            $stockAvailable = $product->stock_quantity;
        }

        if ($stockAvailable <= 0) {
            $this->dispatch('toast', message: 'Selected item is out of stock', type: 'error');
            return;
        }

        if (isset($this->cart[$key])) {
            $newQty = $this->cart[$key]['quantity'] + 1;
            if ($newQty > $stockAvailable) {
                 $this->dispatch('toast', message: 'Maximum stock reached', type: 'warning');
                 return;
            }
            $this->cart[$key]['quantity'] = $newQty;
        } else {
            $this->cart[$key] = [
                'id' => $product->id,
                'name' => $product->name . ($size ? " ($size)" : "") . ($color ? " - $color" : ""),
                'barcode' => $product->barcode,
                'price' => $product->sale_price > 0 ? $product->sale_price : $product->price,
                'stock' => $stockAvailable,
                'quantity' => 1,
                'image' => $product->image,
                'size' => $size,
                'color' => $color
            ];
        }
    }

    public function updateQuantity($key, $qty)
    {
        if (!isset($this->cart[$key])) return;

        $qty = intval($qty);
        if ($qty <= 0) {
            $this->removeFromCart($key);
            return;
        }

        $item = $this->cart[$key];

        $product = Product::find($item['id']);
        $stockAvailable = $product->stock_quantity;

        if (isset($item['size']) || isset($item['color'])) {
             $variant = $product->variants()
                ->when($item['size'] ?? null, fn($q) => $q->where('size', $item['size']))
                ->when($item['color'] ?? null, fn($q) => $q->where('color', $item['color']))
                ->first();
             if ($variant) $stockAvailable = $variant->stock_quantity;
        }

        if ($qty > $stockAvailable) {
            $qty = $stockAvailable;
            $this->dispatch('toast', message: 'Maximum stock reached', type: 'warning');
        }

        $this->cart[$key]['quantity'] = $qty;
    }

    public function removeFromCart($key)
    {
        unset($this->cart[$key]);
    }

    public function resetCart()
    {
        $this->cart = [];
        $this->search = '';
        $this->customerId = null;
        $this->discountType = 'fixed';
        $this->discountAmount = 0;
    }

    public function getTotalProperty()
    {
        $subtotal = collect($this->cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        $discount = 0;
        if ($this->discountAmount > 0) {
            if ($this->discountType === 'percentage') {
                $discount = ($subtotal * $this->discountAmount) / 100;
            } else {
                $discount = $this->discountAmount;
            }
        }

        return max(0, $subtotal - $discount);
    }

    public function getSubtotalProperty()
    {
        return collect($this->cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });
    }

    public function getTotalItemsProperty()
    {
        return collect($this->cart)->sum('quantity');
    }

    public function completeOrder()
    {
        if (empty($this->cart)) {
            $this->dispatch('toast', message: 'Cart is empty', type: 'error');
            return;
        }

        // Create Order
        $customer = $this->selectedCustomer;

        $finalCustomerName = $this->customerType === 'online' ? 'Online Customer' : 'Walk-in Customer';

        if ($customer) {
            $finalCustomerName = $customer->name;
        }

        $order = Order::create([
            'user_id' => $customer ? $customer->id : (auth()->id() ?? 1),
            'total_amount' => $this->getTotalProperty(),
            'status' => 'completed',
            'source' => 'pos',
            'customer_type' => $this->customerType,
            'customer_name' => $finalCustomerName,
            'customer_email' => $customer ? $customer->email : null,
            'customer_phone' => $customer ? $customer->phone : null,
            'customer_address' => $customer ? 'Store Pickup' : null,
            'customer_city' => $customer ? 'Store Pickup' : null,
            'customer_postal_code' => 'N/A',
            'shipping_cost' => 0,
            'delivery_days' => 0,
            'discount_type' => $this->discountType,
            'discount_amount' => $this->discountAmount,
        ]);

        foreach ($this->cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'color' => $item['color'] ?? null,
                'size' => $item['size'] ?? null,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'subtotal' => $item['price'] * $item['quantity'],
                'order_type' => 'regular',
            ]);

            // Update Stock
            $product = Product::find($item['id']);

            if (isset($item['size']) || isset($item['color'])) {
                 $variant = $product->variants()
                    ->when($item['size'] ?? null, fn($q) => $q->where('size', $item['size']))
                    ->when($item['color'] ?? null, fn($q) => $q->where('color', $item['color']))
                    ->first();

                 if ($variant) {
                     $variant->decrement('stock_quantity', $item['quantity']);
                 }
            } else {
                $product->decrement('stock_quantity', $item['quantity']);
            }

            $product->increment('total_sold', $item['quantity']);

             // Sync main stock if variants exist
            if ($product->variants()->exists()) {
                 $product->stock_quantity = $product->variants()->sum('stock_quantity');
                 $product->save();
            }
        }

        $this->resetCart();

        $this->dispatch('toast', message: 'Order completed successfully', type: 'success');
        $this->dispatch('openModal', component: 'admin.pos.modals.invoice-modal', arguments: ['orderId' => $order->id]);
    }

    public function render()
    {
        return view('livewire.admin.pos.new-sale');
    }
}
