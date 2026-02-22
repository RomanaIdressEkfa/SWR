<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;

class FixOrder110 extends Command
{
    protected $signature = 'fix:order110';
    protected $description = 'Fix order 110 total';

    public function handle()
    {
        $order = Order::with('orderItems')->find(110);

        if (!$order) {
            $this->error("Order #110 not found");
            return;
        }

        $itemsTotal = $order->orderItems->sum('subtotal');
        $shipping = $order->shipping_cost;
        $discount = $order->discount_amount;
        $newTotal = $itemsTotal + $shipping - $discount;

        $this->info("Current Total: {$order->total_amount}");
        $this->info("Calculated Total: $itemsTotal (Items) + $shipping (Shipping) - $discount (Discount) = $newTotal");

        if ($this->confirm('Do you want to update the order total?', true)) {
            $order->total_amount = $newTotal;
            $order->save();
            $this->info("Order total updated to $newTotal");
        }
    }
}
