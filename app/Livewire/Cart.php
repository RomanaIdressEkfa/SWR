<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\ShippingLocation;

class Cart extends Component
{
    public $cartItems = [];
    public $cartTotal = 0;
    public $shippingLocations = [];
    public $selectedShippingLocation = '';
    public $shippingCost = 0;
    public $deliveryDays = 3;
    public $finalTotal = 0;

    protected $listeners = ['cart-updated' => 'updateCartData'];

    public function mount()
    {
        $this->shippingLocations = ShippingLocation::where('is_active', true)->get();
        $this->updateCartData();
    }

    public function updateCartData()
    {
        $cart = session('cart', []);
        $this->cartItems = [];
        $this->cartTotal = 0;

        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product) {
                $subtotal = $item['price'] * $item['quantity'];
                $this->cartItems[] = [
                    'id' => $productId,
                    'name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'image' => $item['image'],
                    'subtotal' => $subtotal,
                    'order_type' => $item['order_type'] ?? 'regular'
                ];
                $this->cartTotal += $subtotal;
            }
        }

        $this->updateShipping();
    }

    public function updatedSelectedShippingLocation($locationId)
    {
        if ($locationId) {
            $location = ShippingLocation::find($locationId);
            if ($location) {
                $this->shippingCost = $location->shipping_cost;
                $this->deliveryDays = $location->delivery_days;
                $this->finalTotal = $this->cartTotal + $this->shippingCost;

                // Store in session for checkout
                session(['shipping_location' => $location->toArray()]);
            }
        } else {
            $this->shippingCost = 0;
            $this->deliveryDays = 3;
            $this->finalTotal = $this->cartTotal;

            // Remove from session
            session()->forget('shipping_location');
        }
    }

    public function updateShipping()
    {
        if ($this->selectedShippingLocation) {
            $location = ShippingLocation::find($this->selectedShippingLocation);
            if ($location) {
                $this->shippingCost = $location->shipping_cost;
                $this->deliveryDays = $location->delivery_days;
            }
        } else {
            $this->shippingCost = 0;
            $this->deliveryDays = 3;
        }
        $this->finalTotal = $this->cartTotal + $this->shippingCost;
    }

    public function removeFromCart($productId)
    {
        $cart = session('cart', []);
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session(['cart' => $cart]);
            session(['cart_count' => array_sum(array_column($cart, 'quantity'))]);
            $this->updateCartData();
            $this->dispatch('cart-updated');
        }
    }

    public function clearCart()
    {
        session(['cart' => []]);
        session(['cart_count' => 0]);
        $this->updateCartData();
        $this->dispatch('cart-updated');
    }

    public function updateQuantity($productId, $quantity)
    {
        $cart = session('cart', []);
        if (isset($cart[$productId]) && $quantity > 0) {
            $cart[$productId]['quantity'] = $quantity;
            session(['cart' => $cart]);
            session(['cart_count' => array_sum(array_column($cart, 'quantity'))]);
            $this->updateCartData();
            $this->dispatch('cart-updated');
        }
    }

    public function render()
    {
        return view('livewire.cart');
    }
}
