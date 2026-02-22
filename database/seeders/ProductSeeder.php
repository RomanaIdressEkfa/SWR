<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all();

        $imageFiles = glob(public_path('storage/products/*.{jpg,jpeg,png,gif,webp}'), GLOB_BRACE);
        $images = array_map(function($file) {
            return 'storage/products/' . basename($file);
        }, $imageFiles);

        $products = [
            // Electronics
            ['name' => 'Smartphone Pro Max', 'price' => 89999, 'stock' => 15],
            ['name' => 'Wireless Earbuds', 'price' => 2999, 'stock' => 25],
            ['name' => 'Laptop Stand', 'price' => 1599, 'stock' => 0],
            ['name' => 'USB-C Cable', 'price' => 599, 'stock' => 50],

            // Clothing
            ['name' => 'Cotton T-Shirt', 'price' => 899, 'stock' => 30],
            ['name' => 'Denim Jeans', 'price' => 2499, 'stock' => 20],
            ['name' => 'Summer Dress', 'price' => 1899, 'stock' => 12],
            ['name' => 'Sports Jacket', 'price' => 3499, 'stock' => 8],

            // Home & Kitchen
            ['name' => 'Coffee Maker', 'price' => 4599, 'stock' => 10],
            ['name' => 'Kitchen Blender', 'price' => 3299, 'stock' => 0],
            ['name' => 'Dinner Set', 'price' => 2199, 'stock' => 18],
            ['name' => 'Storage Containers', 'price' => 899, 'stock' => 35],

            // Books
            ['name' => 'Programming Guide', 'price' => 1299, 'stock' => 25],
            ['name' => 'Cookbook Collection', 'price' => 1599, 'stock' => 15],
            ['name' => 'Business Strategy', 'price' => 1899, 'stock' => 20],
            ['name' => 'Novel Collection', 'price' => 999, 'stock' => 30],

            // Sports & Fitness
            ['name' => 'Yoga Mat', 'price' => 1299, 'stock' => 22],
            ['name' => 'Dumbbell Set', 'price' => 3999, 'stock' => 0],
            ['name' => 'Running Shoes', 'price' => 2799, 'stock' => 14],
            ['name' => 'Fitness Tracker', 'price' => 5999, 'stock' => 8],

            // Beauty & Personal Care
            ['name' => 'Face Cream', 'price' => 899, 'stock' => 28],
            ['name' => 'Shampoo Set', 'price' => 1199, 'stock' => 32],
            ['name' => 'Makeup Kit', 'price' => 2499, 'stock' => 0],
            ['name' => 'Body Lotion', 'price' => 649, 'stock' => 40],

            // Toys & Games
            ['name' => 'Board Game', 'price' => 1599, 'stock' => 16],
            ['name' => 'Puzzle Set', 'price' => 799, 'stock' => 24],
            ['name' => 'Action Figure', 'price' => 1299, 'stock' => 19],
            ['name' => 'Educational Toy', 'price' => 1899, 'stock' => 0],

            // Jewelry
            ['name' => 'Silver Necklace', 'price' => 3299, 'stock' => 7],
            ['name' => 'Gold Earrings', 'price' => 5499, 'stock' => 5],
            ['name' => 'Bracelet Set', 'price' => 1899, 'stock' => 12],
            ['name' => 'Ring Collection', 'price' => 4299, 'stock' => 9],

            // Food & Grocery
            ['name' => 'Organic Tea', 'price' => 599, 'stock' => 45],
            ['name' => 'Coffee Beans', 'price' => 1299, 'stock' => 38],
            ['name' => 'Honey Jar', 'price' => 899, 'stock' => 0],
            ['name' => 'Spice Set', 'price' => 699, 'stock' => 52],

            // Health & Wellness
            ['name' => 'Vitamin Supplements', 'price' => 1599, 'stock' => 33],
            ['name' => 'Protein Powder', 'price' => 2899, 'stock' => 21],
            ['name' => 'Essential Oils', 'price' => 1899, 'stock' => 0],
            ['name' => 'Herbal Tea', 'price' => 749, 'stock' => 41],
        ];

        foreach ($products as $index => $product) {
            $category = $categories[$index % count($categories)];

            $productObj = Product::create([
                'name' => $product['name'],
                'slug' => Str::slug($product['name']),
                'description' => 'High quality ' . $product['name'] . ' available at SWR. ' .
                                 'Perfect for your daily needs with excellent quality and affordable price.',
                'price' => $product['price'],
                'image' => !empty($images) ? $images[array_rand($images)] : 'https://via.placeholder.com/300x300/4F46E5/FFFFFF?text=' . urlencode($product['name']),
                'stock_quantity' => $product['stock'],
                'category_id' => $category->id,
                'is_active' => true,
            ]);

            // Add variants for some products
            if ($index % 2 == 0) {
                $colors = ['Green', 'Red', 'Pink', 'Blue'];
                $sizes = ['S', 'M', 'L', 'XL'];

                foreach (array_slice($colors, 0, rand(2, 4)) as $color) {
                    foreach (array_slice($sizes, 0, rand(2, 4)) as $size) {
                        ProductVariant::create([
                            'product_id' => $productObj->id,
                            'color' => $color,
                            'size' => $size,
                            'stock_quantity' => rand(2, 10),
                        ]);
                    }
                }
            }
        }
    }
}
