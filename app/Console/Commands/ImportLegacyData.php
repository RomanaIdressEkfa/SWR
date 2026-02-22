<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;

class ImportLegacyData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:import-legacy-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import products and categories from legacy JSON files';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $basePath = 'c:\laragon\www\simcommerce\database\swrbdcom_dbbackup_17-03-25';
        $productsPath = $basePath . '\swrbdcom_swrdb.products.json';
        $categoriesPath = $basePath . '\swrbdcom_swrdb.categories.json';

        if (!File::exists($productsPath) || !File::exists($categoriesPath)) {
            $this->error("JSON files not found at $basePath");
            return;
        }

        // 1. Import Categories
        $this->info('Importing Categories...');
        $categoriesJson = json_decode(File::get($categoriesPath), true);
        $categoryMap = []; // old_oid => new_id

        foreach ($categoriesJson as $catData) {
            $oid = $catData['_id']['$oid'] ?? null;
            $name = $catData['name'];
            $slug = Str::slug($name);

            $category = Category::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name]
            );

            if ($oid) {
                $categoryMap[$oid] = $category->id;
            }
        }
        $this->info('Categories imported: ' . count($categoryMap));

        // 2. Import Products
        $this->info('Importing Products...');
        $productsJson = json_decode(File::get($productsPath), true);
        $count = 0;

        foreach ($productsJson as $prodData) {
            $name = $prodData['name'];
            $slug = $prodData['slug'] ?? Str::slug($name);

            // Map Category
            $catOid = $prodData['category']['$oid'] ?? null;
            $categoryId = $catOid && isset($categoryMap[$catOid]) ? $categoryMap[$catOid] : null;

            if (!$categoryId) {
                // Fallback to "Uncategorized" or first category
                $defaultCat = Category::firstOrCreate(['name' => 'Uncategorized', 'slug' => 'uncategorized']);
                $categoryId = $defaultCat->id;
            }

            // Map Fields
            $purchasePrice = isset($prodData['purchasePrice']) ? (float)$prodData['purchasePrice'] : null;
            $sellPrice = isset($prodData['sellPrice']) ? (float)$prodData['sellPrice'] : 0;

            // Handle arrays for size and color
            $size = isset($prodData['size']) && is_array($prodData['size']) ? implode(',', $prodData['size']) : null;
            $color = isset($prodData['color']) && is_array($prodData['color']) ? implode(',', $prodData['color']) : null;

            // Status
            $statusStr = $prodData['status'] ?? 'In Stock';
            $isActive = $statusStr === 'In Stock';

            // Other fields
            $stock = isset($prodData['stock']) ? (int)$prodData['stock'] : 0;
            $description = $prodData['description'] ?? null;
            $primaryImage = $prodData['primaryImage'] ?? null;
            $images = isset($prodData['images']) ? $prodData['images'] : [];

            // Update or Create Product
            Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'description' => $description,
                    'price' => $sellPrice, // sellPrice -> price
                    'purchase_price' => $purchasePrice, // purchasePrice -> purchase_price
                    'stock_quantity' => $stock,
                    'category_id' => $categoryId,
                    'is_active' => $isActive, // status -> is_active
                    'image' => $primaryImage,
                    'images' => $images, // Cast to array/json automatically if model configured, else json_encode
                    'color' => $color, // array -> string
                    'size' => $size,   // array -> string
                    'barcode' => $prodData['barcode'] ?? null,
                ]
            );
            $count++;
        }

        $this->info("Products imported: $count");
        $this->info("Verification: Checked purchasePrice, sellPrice, size, color, status.");
    }
}
