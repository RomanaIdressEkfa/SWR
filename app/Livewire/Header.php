<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use Livewire\Attributes\On;

class Header extends Component
{
    public $cartCount = 0;
    public $cartItems = [];
    public $cartTotal = 0;

    /* protected $listeners = [
        'cart-updated' => 'updateCartCount',
        'addToCart' => 'addToCart',
        'buyNow' => 'buyNow'
    ]; */

    public function mount()
    {
        $this->updateCartData();
    }

    #[On('buyNow')]
    public function buyNow($productId, $quantity = 1, $color = null, $size = null)
    {
        $product = Product::find($productId);

        if ($product && $product->stock_quantity <= 0) {
            // If out of stock, redirect to pre-order flow
            return $this->preOrder($productId, $quantity, $color, $size);
        }

        session(['cart' => []]);
        session(['cart_count' => 0]);

        $this->addToCart($productId, $quantity, $color, $size);
        return $this->redirect('/checkout', navigate: true);
    }

    #[On('preOrder')]
    public function preOrder($productId, $quantity = 1, $color = null, $size = null)
    {
        $product = Product::find($productId);

        if (!$product) {
            $this->dispatch('toast', ['type' => 'error', 'message' => 'Product not found!']);
            return;
        }

        $cartKey = $productId;
        if ($color || $size) {
            $cartKey = $productId . '_' . $color . '_' . $size;
        }

        $preOrderCart = [
            $cartKey => [
                'id' => $productId,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'image' => $product->image,
                'order_type' => 'pre-order',
                'color' => $color,
                'size' => $size,
            ]
        ];

        session(['pre_order_cart' => $preOrderCart]);

        return $this->redirect('/checkout?mode=pre-order', navigate: true);
    }

    #[On('addToCart')]
    public function addToCart($productId, $quantity = 1, $color = null, $size = null)
    {
        $cart = session()->get('cart', []);
        $product = Product::find($productId);

        if (!$product) {
            $this->dispatch('toast', ['type' => 'error', 'message' => 'Product not found!']);
            return;
        }

        $isInStock = $product->stock_quantity > 0;
        $orderType = $isInStock ? 'regular' : 'pre-order';

        $cartKey = $productId;
        if ($color || $size) {
            $cartKey = $productId . '_' . $color . '_' . $size;
        }

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $quantity;
        } else {
            $cart[$cartKey] = [
                'id' => $productId,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'image' => $product->image,
                'order_type' => $orderType,
                'color' => $color,
                'size' => $size,
            ];
        }

        session(['cart' => $cart]);
        session(['cart_count' => array_sum(array_column($cart, 'quantity'))]);

        $this->updateCartData();
        $this->dispatch('cart-updated');
        $this->dispatch('toast', [
            'type' => 'success',
            'message' => $orderType === 'regular'
                ? 'Product added to cart successfully!'
                : 'Pre-order placed successfully!'
        ]);
    }

    #[On('cart-updated')]
    public function updateCartCount()
    {
        $this->updateCartData();
    }

    public function updateCartData()
    {
        $cart = session('cart', []);
        $this->cartItems = [];
        $this->cartTotal = 0;
        $this->cartCount = 0;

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
                    'subtotal' => $subtotal
                ];
                $this->cartTotal += $subtotal;
                $this->cartCount += $item['quantity'];
            }
        }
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

    public function render()
    {
        return view('livewire.header');
    }
}
