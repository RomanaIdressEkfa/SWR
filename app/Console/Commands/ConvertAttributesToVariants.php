<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ConvertAttributesToVariants extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'products:convert-variants';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Convert existing product color and size attributes to ProductVariant records';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting conversion of product attributes to variants...');

        $products = Product::where(function($q) {
                $q->whereNotNull('color')->where('color', '!=', '');
            })
            ->orWhere(function($q) {
                $q->whereNotNull('size')->where('size', '!=', '');
            })
            ->get();

        $count = 0;

        foreach ($products as $product) {
            // Skip if product already has variants
            if ($product->variants()->count() > 0) {
                continue;
            }

            $colors = $product->color ? array_map('trim', explode(',', $product->color)) : [null];
            $sizes = $product->size ? array_map('trim', explode(',', $product->size)) : [null];
            
            // Remove empty strings if any
            $colors = array_filter($colors, fn($c) => $c === null || $c !== '');
            $sizes = array_filter($sizes, fn($s) => $s === null || $s !== '');

            if (empty($colors)) $colors = [null];
            if (empty($sizes)) $sizes = [null];

            $variantsData = [];

            foreach ($colors as $color) {
                foreach ($sizes as $size) {
                    if ($color === null && $size === null) {
                        continue;
                    }
                    $variantsData[] = [
                        'color' => $color,
                        'size' => $size,
                    ];
                }
            }

            if (empty($variantsData)) {
                continue;
            }

            $variantCount = count($variantsData);
            $totalStock = $product->stock_quantity;
            
            $baseStock = floor($totalStock / $variantCount);
            $remainder = $totalStock % $variantCount;

            DB::transaction(function () use ($product, $variantsData, $baseStock, $remainder) {
                foreach ($variantsData as $index => $data) {
                    $stock = $baseStock + ($index < $remainder ? 1 : 0);
                    
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'color' => $data['color'],
                        'size' => $data['size'],
                        'stock_quantity' => $stock,
                    ]);
                }
                
                // We do NOT clear the legacy columns here to maintain backward compatibility
                // with existing views until they are updated.
                // However, we set the product stock_quantity to 0? 
                // No, ProductForm logic calculates global stock from variants. 
                // Product::isInStock checks variants sum.
                // So leaving global stock as is might be confusing if it's not synced.
                // But Product::getTotalStock() prefers variant sum.
                
                // Let's set product stock_quantity to the sum of variants (which is same as original)
                // just to be consistent.
                $product->stock_quantity = $product->variants()->sum('stock_quantity');
                $product->save();
            });

            $this->info("Converted Product ID {$product->id}: {$variantCount} variants created.");
            $count++;
        }

        $this->info("Conversion completed. {$count} products processed.");
    }
}
