<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\ShippingLocation;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;

class Checkout extends Component
{
    public $cartItems = [];
    public $cartTotal = 0;
    public $shippingCost = 0;
    public $finalTotal = 0;
    public $deliveryDays = 3;
    public $shippingLocation = null;
    public $shippingLocations = [];
    public $selectedShippingLocationId = null;

    // Form fields
    public $name = '';
    public $email = '';
    public $phone = '';
    public $address = '';
    public $notes = '';
    public $orderType = 'regular';

    public function mount()
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Get cart data
        $this->loadCartData();
        $this->detectOrderType();

        $this->shippingLocations = ShippingLocation::where('is_active', true)->get();

        // Get shipping location from session
        $this->shippingLocation = session('shipping_location');
        if ($this->shippingLocation) {
            $this->selectedShippingLocationId = $this->shippingLocation['id'];
            $this->shippingCost = $this->shippingLocation['shipping_cost'];
            $this->deliveryDays = $this->shippingLocation['delivery_days'];
        }

        $this->finalTotal = $this->cartTotal + $this->shippingCost;

        // Pre-fill user data
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
    }

    public function updatedSelectedShippingLocationId($value)
    {
        if ($value) {
            $location = ShippingLocation::find($value);
            if ($location) {
                $this->shippingLocation = $location->toArray();
                $this->shippingCost = $location->shipping_cost;
                $this->deliveryDays = $location->delivery_days;
                $this->finalTotal = $this->cartTotal + $this->shippingCost;
            }
        } else {
            $this->shippingLocation = null;
            $this->shippingCost = 0;
            $this->finalTotal = $this->cartTotal;
        }
    }

    public function detectOrderType()
    {
        $isPreOrder = false;
        foreach ($this->cartItems as $item) {
            if (($item['order_type'] ?? 'regular') === 'pre-order') {
                $isPreOrder = true;
                break;
            }
        }
        $this->orderType = $isPreOrder ? 'pre-order' : 'regular';
    }

    public function loadCartData()
    {
        $mode = request()->get('mode');

        if ($mode === 'pre-order') {
            $cart = session('pre_order_cart', []);
        } else {
            $cart = session('cart', []);
        }

        $this->cartItems = [];
        $this->cartTotal = 0;

        foreach ($cart as $key => $item) {
            $product = Product::find($item['id']);
            if ($product) {
                $subtotal = $item['price'] * $item['quantity'];
                $this->cartItems[] = [
                    'id' => $item['id'],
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
    }

    public function placeOrder()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'selectedShippingLocationId' => 'required',
            'notes' => 'nullable|string|max:1000',
            'orderType' => 'required|in:regular,pre-order'
        ]);

        if (count($this->cartItems) === 0) {
            session()->flash('error', 'Your cart is empty.');
            return;
        }

        if (!$this->shippingLocation) {
            session()->flash('error', 'Please select a shipping location.');
            return;
        }

        // Create order
        $order = Order::create([
            'user_id' => Auth::id(),
            'total_amount' => $this->finalTotal,
            'shipping_cost' => $this->shippingCost,
            'shipping_location' => $this->shippingLocation['name'],
            'delivery_days' => $this->deliveryDays,
            'status' => 'pending',
            'customer_name' => $this->name,
            'customer_email' => $this->email,
            'customer_phone' => $this->phone,
            'customer_address' => $this->address,
            'customer_city' => '',
            'customer_postal_code' => '',
            'notes' => $this->notes,
            'order_type' => $this->orderType
        ]);

        // Create order items
        foreach ($this->cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'subtotal' => $item['subtotal'],
                'order_type' => $item['order_type']
            ]);
        }

        // Clear cart
        if ($this->orderType === 'pre-order') {
            session()->forget('pre_order_cart');
        } else {
            session(['cart' => []]);
            session(['cart_count' => 0]);
        }
        session()->forget('shipping_location');

        // Redirect to order confirmation or orders page
        return redirect()->route('orders.index')->with('success', 'Order placed successfully!');
    }

    public function render()
    {
        return view('livewire.checkout');
    }
}
