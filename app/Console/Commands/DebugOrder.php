<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;

class DebugOrder extends Command
{
    protected $signature = 'debug:order {id}';
    protected $description = 'Debug order details';

    public function handle()
    {
        $id = $this->argument('id');
        $order = Order::with('orderItems.product')->find($id);

        if (!$order) {
            $this->error("Order #$id not found");
            return;
        }

        $this->info("Order #{$order->id}");
        $this->info("Total Amount: {$order->total_amount}");
        $this->info("Shipping Cost: {$order->shipping_cost}");
        $this->info("Discount: {$order->discount_amount}");
        $this->table(
            ['Product', 'Qty', 'Price (in Item)', 'Subtotal', 'Product Regular Price', 'Product Sale Price'],
            $order->orderItems->map(function ($item) {
                return [
                    $item->product->name ?? 'Unknown',
                    $item->quantity,
                    $item->price,
                    $item->subtotal,
                    $item->product->price ?? 'N/A',
                    $item->product->sale_price ?? 'N/A',
                ];
            })
        );
    }
}
