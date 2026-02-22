<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

class BackupImportSeeder extends Seeder
{
    protected $oidMap = [
        'users' => [],
        'categories' => [],
        'products' => [],
    ];

    public function run()
    {
        // Disable FK checks
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();

        User::truncate();
        Category::truncate();
        Product::truncate();
        Order::truncate();
        OrderItem::truncate();
        \Illuminate\Support\Facades\DB::table('role_user')->truncate();

        // Ensure roles exist
        $this->ensureRolesExist();

        $path = database_path('swrbd-db-230126');

        // Check if backup directory exists
        if (!File::isDirectory($path)) {
            $this->command->error("Backup directory not found: {$path}");
            return;
        }

        $this->command->info("Importing data from: {$path}");

        $this->importUsers($path . '/swrbd-lifestyle.users.json');
        $this->importCategories($path . '/swrbd-lifestyle.categories.json');
        $this->importProducts($path . '/swrbd-lifestyle.products.json');
        $this->importOrders($path . '/swrbd-lifestyle.orders.json');
        $this->importSales($path . '/swrbd-lifestyle.sales.json');

        $this->command->info('Data import completed successfully!');

        // Enable FK checks
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();
    }

    protected function importUsers($file)
    {
        if (!File::exists($file)) {
            $this->command->warn("Users file not found: {$file}");
            return;
        }

        $json = json_decode(File::get($file), true);
        $count = count($json);
        $this->command->info("Importing {$count} users...");

        $processed = 0;
        foreach ($json as $index => $item) {
            try {
                $oid = $item['_id']['$oid'];

                // Determine role
                $userType = 'customer';
                $role = null;
                if (isset($item['role'])) {
                    if ($item['role'] === 'admin') {
                        $userType = 'employee';
                        $role = 'admin';
                    } elseif ($item['role'] === 'customer') {
                        $userType = 'customer';
                    }
                }

                // Fix password for specific admin user
                $password = $item['password'] ?? Hash::make('password');
                if (str_starts_with($password, '$2a$')) {
                    $password = str_replace('$2a$', '$2y$', $password);
                }
                if (($item['email'] ?? '') === 'radhika.admin@swr.com') {
                    $password = Hash::make('monirwebsite1');
                }

                $user = User::create([
                    'name' => $item['name'] ?? 'Unknown',
                    'email' => $item['email'] ?? null,
                    'phone' => $item['phone'] ?? null,
                    'password' => $password,
                    'user_type' => $userType,
                    'role' => $role,
                    'created_at' => $this->parseDate($item['createdAt'] ?? null),
                    'updated_at' => $this->parseDate($item['updatedAt'] ?? null),
                ]);

                // Assign Role Model
                if ($role === 'admin') {
                    $roleModel = \App\Models\Role::where('slug', 'admin')->first();
                    if ($roleModel) {
                        $user->roles()->attach($roleModel->id);
                    }
                } elseif ($userType === 'employee') {
                     $roleModel = \App\Models\Role::where('slug', 'employee')->first();
                     if ($roleModel) {
                         $user->roles()->attach($roleModel->id);
                     }
                } elseif ($userType === 'customer') {
                     // Optional: Assign customer role if it exists
                     $roleModel = \App\Models\Role::where('slug', 'customer')->first();
                     if ($roleModel) {
                         $user->roles()->attach($roleModel->id);
                     }
                }

                $this->oidMap['users'][$oid] = $user->id;
                $processed++;

                // Show progress every 100 users (much less frequent)
                if ($processed % 100 === 0) {
                    $this->command->info("Processed {$processed}/{$count} users...");
                }

            } catch (\Exception $e) {
                $this->command->error("Error processing user at index {$index}: " . $e->getMessage());
                $this->command->error("User data: " . json_encode($item));
                // Continue with next user instead of stopping
                continue;
            }
        }

        $this->command->info("Imported {$processed}/{$count} users successfully.");
    }

    protected function importCategories($file)
    {
        if (!File::exists($file)) {
            $this->command->warn("Categories file not found: {$file}");
            return;
        }

        $json = json_decode(File::get($file), true);
        $count = count($json);
        $this->command->info("Importing {$count} categories...");

        foreach ($json as $item) {
            $oid = $item['_id']['$oid'];

            $category = Category::create([
                'name' => $item['name'],
                'slug' => $item['slug'] ?? \Illuminate\Support\Str::slug($item['name']),
                'created_at' => $this->parseDate($item['createdAt'] ?? null),
                'updated_at' => $this->parseDate($item['updatedAt'] ?? null),
            ]);

            $this->oidMap['categories'][$oid] = $category->id;
        }

        $this->command->info("Imported {$count} categories successfully.");
    }

    protected function importProducts($file)
    {
        if (!File::exists($file)) {
            $this->command->warn("Products file not found: {$file}");
            return;
        }

        $json = json_decode(File::get($file), true);
        $count = count($json);
        $this->command->info("Importing {$count} products...");

        foreach ($json as $item) {
            $oid = $item['_id']['$oid'];
            $catOid = $item['category']['$oid'] ?? null;
            $catId = $catOid ? ($this->oidMap['categories'][$catOid] ?? null) : null;

            $colors = $item['color'] ?? [];
            $sizes = $item['size'] ?? [];

            $product = Product::create([
                'name' => $item['name'],
                'slug' => $item['slug'] ?? \Illuminate\Support\Str::slug($item['name']),
                'description' => $item['description'] ?? '',
                'purchase_price' => $item['purchasePrice'] ?? 0,
                'price' => $item['sellPrice'] ?? 0,
                'image' => $item['primaryImage'] ?? null,
                'images' => $item['images'] ?? [],
                'stock_quantity' => $item['stock'] ?? 0,
                'alert_quantity' => $item['stockAlertLevel'] ?? 5,
                'category_id' => $catId,
                'is_active' => ($item['status'] ?? 'In Stock') === 'In Stock',
                'is_featured' => $item['isFeatured'] ?? false,
                'total_sold' => $item['salesCount'] ?? 0,
                'views' => $item['viewsCount'] ?? 0,
                'barcode' => $item['barcode'] ?? null,
                'color' => !empty($colors) ? implode(',', $colors) : null,
                'size' => !empty($sizes) ? implode(',', $sizes) : null,
                'created_at' => $this->parseDate($item['createdAt'] ?? null),
                'updated_at' => $this->parseDate($item['updatedAt'] ?? null),
            ]);

            // Create Variants
            $variants = [];
            if (!empty($colors) && !empty($sizes)) {
                foreach ($colors as $c) {
                    foreach ($sizes as $s) {
                        $variants[] = ['color' => $c, 'size' => $s];
                    }
                }
            } elseif (!empty($colors)) {
                foreach ($colors as $c) {
                    $variants[] = ['color' => $c, 'size' => null];
                }
            } elseif (!empty($sizes)) {
                foreach ($sizes as $s) {
                    $variants[] = ['color' => null, 'size' => $s];
                }
            } else {
                // Create default variant if no options exist
                $variants[] = ['color' => null, 'size' => null];
            }

            $totalStock = $item['stock'] ?? 0;
            $variantCount = count($variants);

            if ($variantCount > 0) {
                $perVariant = floor($totalStock / $variantCount);
                $remainder = $totalStock % $variantCount;

                foreach ($variants as $index => $v) {
                    $qty = $perVariant + ($index === 0 ? $remainder : 0);
                    \App\Models\ProductVariant::create([
                        'product_id' => $product->id,
                        'color' => $v['color'],
                        'size' => $v['size'],
                        'stock_quantity' => $qty,
                    ]);
                }
            }

            $this->oidMap['products'][$oid] = $product->id;
        }

        $this->command->info("Imported {$count} products successfully.");
    }

    protected function importOrders($file)
    {
        if (!File::exists($file)) {
            $this->command->warn("Orders file not found: {$file}");
            return;
        }

        $json = json_decode(File::get($file), true);
        $count = count($json);
        $this->command->info("Importing {$count} orders...");

        // Batch processing for better performance
        $ordersData = [];
        $orderItemsData = [];
        $processed = 0;

        // Get the starting ID
        $nextId = Order::max('id') + 1;

        // Pre-fetch guest user to avoid repeated queries
        $guestUser = User::firstOrCreate(
            ['email' => 'guest@example.com'],
            [
                'name' => 'Guest Customer',
                'phone' => '0000000000',
                'password' => Hash::make('password'),
                'user_type' => 'customer'
            ]
        );

        // Process all items first to build batch data
        foreach ($json as $item) {
            // Get user ID - use cached guest user or lookup from map
            $customerOid = $item['customer']['$oid'] ?? null;
            $userId = $customerOid ? ($this->oidMap['users'][$customerOid] ?? null) : null;

            if (!$userId) {
                $userId = $guestUser->id;
            }

            // Map order type
            $orderType = $item['orderType'] ?? 'regular';
            if ($orderType === 'pre_order') $orderType = 'pre-order';
            if ($orderType === 'order') $orderType = 'regular';
            if (!in_array($orderType, ['regular', 'pre-order'])) $orderType = 'regular';

            // Build order data for batch insert
            $ordersData[] = [
                'id' => $nextId,
                'user_id' => $userId,
                'total_amount' => $item['totalAmount'] ?? 0,
                'shipping_cost' => $item['shippingCost'] ?? 0,
                'shipping_location' => $item['division'] ?? 'Dhaka',
                'status' => $item['orderStatus'] ?? 'pending',
                'customer_name' => 'Guest Customer',
                'customer_email' => 'unknown@example.com',
                'customer_phone' => '0000000000',
                'customer_address' => $item['address'] ?? 'Unknown Address',
                'customer_city' => $item['division'] ?? 'Dhaka',
                'customer_postal_code' => '1000',
                'notes' => $item['notes'] ?? null,
                'order_type' => $orderType,
                'created_at' => $this->parseDate($item['createdAt'] ?? null),
                'updated_at' => $this->parseDate($item['updatedAt'] ?? null),
            ];

            // Build order items data
            if (isset($item['products']) && is_array($item['products'])) {
                foreach ($item['products'] as $prodItem) {
                    $prodOid = $prodItem['product']['$oid'] ?? null;
                    $prodId = $prodOid ? ($this->oidMap['products'][$prodOid] ?? null) : null;

                    if ($prodId) {
                        $orderItemsData[] = [
                            'order_id' => $nextId,
                            'product_id' => $prodId,
                            'quantity' => $prodItem['quantity'] ?? 1,
                            'price' => $prodItem['price'] ?? 0,
                            'subtotal' => ($prodItem['price'] ?? 0) * ($prodItem['quantity'] ?? 1),
                            'order_type' => 'regular',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                }
            }

            $processed++;
            $nextId++;
        }

        // Batch insert orders
        if (!empty($ordersData)) {
            Order::insert($ordersData);

            // Batch insert order items
            if (!empty($orderItemsData)) {
                OrderItem::insert($orderItemsData);
            }
        }

        $this->command->info("Imported {$processed} orders successfully.");
    }

    protected function importSales($file)
    {
        if (!File::exists($file)) {
            $this->command->warn("Sales file not found: {$file}");
            return;
        }

        $json = json_decode(File::get($file), true);
        $count = count($json);
        $this->command->info("Importing {$count} sales...");

        // Batch processing - collect all data first, then insert in batches
        $ordersData = [];
        $orderItemsData = [];
        $processed = 0;
        $errorCount = 0;

        // Get the starting ID
        $nextId = Order::max('id') + 1;

        // Pre-fetch guest user to avoid repeated queries
        $guestUser = User::firstOrCreate(
            ['email' => 'guest@example.com'],
            [
                'name' => 'Guest Customer',
                'phone' => '0000000000',
                'password' => Hash::make('password'),
                'user_type' => 'customer'
            ]
        );

        // Process all items first to build batch data
        foreach ($json as $index => $item) {
            try {
                // Map sales to regular orders, maybe add note
                $item['notes'] = ($item['notes'] ?? '') . ' [POS Sale]';

                // Get user ID - use cached guest user or lookup from map
                $customerOid = $item['customer']['$oid'] ?? null;
                $userId = $customerOid ? ($this->oidMap['users'][$customerOid] ?? null) : null;

                if (!$userId) {
                    $userId = $guestUser->id;
                }

                // Map order type
                $orderType = $item['orderType'] ?? 'regular';
                if ($orderType === 'order') $orderType = 'regular';
                if (!in_array($orderType, ['regular', 'pre-order'])) $orderType = 'regular';

                // Build order data for batch insert
                $ordersData[] = [
                    'id' => $nextId,
                    'user_id' => $userId,
                    'source' => 'pos',
                    'total_amount' => $item['totalAmount'] ?? 0,
                    'shipping_cost' => $item['shippingCost'] ?? 0,
                    'shipping_location' => $item['division'] ?? 'Dhaka',
                    'status' => $item['orderStatus'] ?? 'pending',
                    'customer_name' => 'Guest Customer',
                    'customer_email' => 'unknown@example.com',
                    'customer_phone' => '0000000000',
                    'customer_address' => $item['address'] ?? 'Unknown Address',
                    'customer_city' => $item['division'] ?? 'Dhaka',
                    'customer_postal_code' => '1000',
                    'notes' => $item['notes'] ?? null,
                    'order_type' => $orderType,
                    'created_at' => $this->parseDate($item['createdAt'] ?? null),
                    'updated_at' => $this->parseDate($item['updatedAt'] ?? null),
                ];

                // Build order items data
                if (isset($item['products']) && is_array($item['products'])) {
                    foreach ($item['products'] as $prodItem) {
                        $prodOid = $prodItem['product']['$oid'] ?? null;
                        $prodId = $prodOid ? ($this->oidMap['products'][$prodOid] ?? null) : null;

                        if ($prodId) {
                            $orderItemsData[] = [
                                'order_id' => $nextId,
                                'product_id' => $prodId,
                                'quantity' => $prodItem['quantity'] ?? 1,
                                'price' => $prodItem['price'] ?? 0,
                                'subtotal' => ($prodItem['price'] ?? 0) * ($prodItem['quantity'] ?? 1),
                                'order_type' => 'regular',
                                'created_at' => now(),
                                'updated_at' => now(),
                            ];
                        }
                    }
                }

                $processed++;
                $nextId++;

                // Show progress every 500 items (much less frequent)
                if ($processed % 500 === 0) {
                    $this->command->info("Processed {$processed}/{$count} sales...");
                }

            } catch (\Exception $e) {
                $errorCount++;
                // Only show first few errors to avoid spam
                if ($errorCount <= 3) {
                    $this->command->error("Error processing sales item {$index}: " . $e->getMessage());
                }
                // Continue with next item instead of stopping
                continue;
            }
        }

        // Batch insert orders
        if (!empty($ordersData)) {
            $this->command->info("Inserting {$processed} orders in batch...");
            // Use chunking to avoid placeholder limits (MySQL has a limit on placeholders)
            // But insert() builds a single query. If 5000 rows, it might be too big.
            // Let's chunk the insertion itself to be safe.
            $chunkSize = 500;

            // We need to sync orderItemsData insertion with ordersData chunks?
            // No, because IDs are already assigned! We can chunk them independently.

            foreach (array_chunk($ordersData, $chunkSize) as $chunk) {
                Order::insert($chunk);
            }

            foreach (array_chunk($orderItemsData, $chunkSize) as $chunk) {
                OrderItem::insert($chunk);
            }
        }

        if ($errorCount > 0) {
            $this->command->warn("Completed with {$errorCount} errors.");
        }
        $this->command->info("Imported {$processed}/{$count} sales successfully.");
    }

    protected function createOrder($item, $defaultType = 'regular')
    {
        try {
            $customerOid = $item['customer']['$oid'] ?? null;
            $userId = $customerOid ? ($this->oidMap['users'][$customerOid] ?? null) : null;

            $customerName = 'Unknown';
            $customerPhone = 'Unknown';
            $customerEmail = null;

            if ($userId) {
                $user = User::find($userId);
                if ($user) {
                    $customerName = $user->name;
                    $customerPhone = $user->phone ?? 'Unknown';
                    $customerEmail = $user->email;
                }
            } else {
                // If user not found (or guest), create a placeholder or assign to a default user?
                // Since user_id is required in DB schema, we must provide one.
                // Let's create a generic "Walk-in Customer" if not exists, or assign to first user.
                $user = User::firstOrCreate(
                    ['email' => 'guest@example.com'],
                    [
                        'name' => 'Guest Customer',
                        'phone' => '0000000000',
                        'password' => Hash::make('password'),
                        'user_type' => 'customer'
                    ]
                );
                $userId = $user->id;
                $customerName = $user->name;
                $customerPhone = $user->phone;
            }

            // Map order type
            $orderType = $item['orderType'] ?? $defaultType;
            if ($orderType === 'order') $orderType = 'regular';
            if (!in_array($orderType, ['regular', 'pre-order'])) $orderType = 'regular';

            $order = Order::create([
                'user_id' => $userId,
                'total_amount' => $item['totalAmount'] ?? 0,
                'shipping_cost' => $item['shippingCost'] ?? 0,
                'shipping_location' => $item['division'] ?? 'Dhaka',
                'status' => $item['orderStatus'] ?? 'pending',
                'customer_name' => $customerName,
                'customer_email' => $customerEmail ?? 'unknown@example.com',
                'customer_phone' => $customerPhone,
                'customer_address' => $item['address'] ?? 'Unknown Address',
                'customer_city' => $item['division'] ?? 'Dhaka',
                'customer_postal_code' => '1000',
                'notes' => $item['notes'] ?? null,
                'order_type' => $orderType,
                'created_at' => $this->parseDate($item['createdAt'] ?? null),
                'updated_at' => $this->parseDate($item['updatedAt'] ?? null),
            ]);

            if (isset($item['products']) && is_array($item['products'])) {
                foreach ($item['products'] as $prodItem) {
                    $prodOid = $prodItem['product']['$oid'] ?? null;
                    $prodId = $prodOid ? ($this->oidMap['products'][$prodOid] ?? null) : null;

                    if ($prodId) {
                        OrderItem::create([
                            'order_id' => $order->id,
                            'product_id' => $prodId,
                            'quantity' => $prodItem['quantity'] ?? 1,
                            'price' => $prodItem['price'] ?? 0,
                            'subtotal' => ($prodItem['price'] ?? 0) * ($prodItem['quantity'] ?? 1),
                        ]);
                    }
                }
            }
        } catch (\Exception $e) {
            $this->command->error("Error creating order: " . $e->getMessage());
            $this->command->error("Order data: " . json_encode($item));
            throw $e;
        }
    }

    protected function parseDate($dateData)
    {
        if (!$dateData) return now();
        if (isset($dateData['$date'])) {
            return Carbon::parse($dateData['$date']);
        }
        return now();
    }

    protected function ensureRolesExist()
    {
        // Create Admin Role
        \App\Models\Role::firstOrCreate(['slug' => 'admin'], [
            'name' => 'Administrator',
            'description' => 'Full access to everything'
        ]);

        // Create Employee Role
        \App\Models\Role::firstOrCreate(['slug' => 'employee'], [
            'name' => 'Staff',
            'description' => 'Limited access to management'
        ]);

        // Create Customer Role
        \App\Models\Role::firstOrCreate(['slug' => 'customer'], [
            'name' => 'Customer',
            'description' => 'Regular customer'
        ]);
    }
}
