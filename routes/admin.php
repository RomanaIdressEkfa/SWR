<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;

// Admin dashboard (protected route)
Route::get('/dashboard', \App\Livewire\Admin\Dashboard::class)->name('admin.dashboard');

// Shipping
Route::get('/shipping', \App\Livewire\Admin\Shipping\Index::class)->name('admin.shipping.index');

// Settings
Route::get('/settings', function () {
    $limit = \App\Models\Setting::where('key', 'homepage_product_limit')->value('value') ?? 4;
    $maintenanceMode = \App\Models\Setting::where('key', 'maintenance_mode')->value('value');
    $facebookLink = \App\Models\Setting::where('key', 'maintenance_facebook_link')->value('value');
    $brandName = \App\Models\Setting::where('key', 'brand_name')->value('value');
    $brandLogo = \App\Models\Setting::where('key', 'brand_logo')->value('value');
    $shopAddress = \App\Models\Setting::where('key', 'shop_address')->value('value');
    $shopPhone = \App\Models\Setting::where('key', 'shop_phone')->value('value');
    $invoiceFooterNote = \App\Models\Setting::where('key', 'invoice_footer_note')->value('value');

    return view('admin.settings.index', compact('limit', 'maintenanceMode', 'facebookLink', 'brandName', 'brandLogo', 'shopAddress', 'shopPhone', 'invoiceFooterNote'));
})->name('admin.settings.index');

Route::post('/settings', function () {
    \Illuminate\Support\Facades\Log::info('Settings Update Route Hit. Request Data:', request()->all());

    try {
        $validated = request()->validate([
            'limit' => 'required|in:4,8,12,16',
            'maintenance_facebook_link' => 'nullable|string', // Relaxed from url to string
            'brand_name' => 'nullable|string|max:255',
            'brand_logo' => 'nullable|image|max:1024', // 1MB Max
            'shop_address' => 'nullable|string',
            'shop_phone' => 'nullable|string|max:20',
            'invoice_footer_note' => 'nullable|string',
        ]);
    } catch (\Illuminate\Validation\ValidationException $e) {
        \Illuminate\Support\Facades\Log::error('Settings Validation Failed:', $e->errors());
        // Return back with errors so user sees them
        throw $e;
    }

    \Illuminate\Support\Facades\Log::info('Validation Passed. Proceeding to update.');

    Setting::updateOrCreate(
        ['key' => 'homepage_product_limit'],
        ['value' => $validated['limit']]
    );

    Setting::updateOrCreate(
        ['key' => 'maintenance_mode'],
        ['value' => request()->has('maintenance_mode') ? '1' : '0']
    );

    Setting::updateOrCreate(
        ['key' => 'maintenance_facebook_link'],
        ['value' => $validated['maintenance_facebook_link'] ?? '']
    );

    Setting::updateOrCreate(
        ['key' => 'brand_name'],
        ['value' => $validated['brand_name'] ?? 'SWR']
    );

    // Explicitly update shop information
    $shopAddress = request('shop_address');
    $shopPhone = request('shop_phone');
    $invoiceFooterNote = request('invoice_footer_note');

    \Illuminate\Support\Facades\Log::info('Updating Shop Info:', [
        'address' => $shopAddress,
        'phone' => $shopPhone,
        'note' => $invoiceFooterNote
    ]);

    Setting::updateOrCreate(
        ['key' => 'shop_address'],
        ['value' => $shopAddress]
    );

    Setting::updateOrCreate(
        ['key' => 'shop_phone'],
        ['value' => $shopPhone]
    );

    Setting::updateOrCreate(
        ['key' => 'invoice_footer_note'],
        ['value' => $invoiceFooterNote]
    );

    if (request()->hasFile('brand_logo')) {
        $path = request()->file('brand_logo')->store('settings', 'cloudinary');
        $url = Storage::disk('cloudinary')->url($path);
        Setting::updateOrCreate(
            ['key' => 'brand_logo'],
            ['value' => $path]
        );
    }

    return redirect()->back()->with('success', 'Settings updated successfully!');
})->name('admin.settings.store');

Route::delete('/settings/remove-logo', function () {
    try {
        $currentLogo = Setting::where('key', 'brand_logo')->value('value');
        if ($currentLogo) {
            if (!Str::startsWith($currentLogo, ['http', 'https'])) {
                try {
                    Storage::disk('cloudinary')->delete($currentLogo);
                } catch (\Exception $e) {
                    if (Storage::disk('public')->exists($currentLogo)) {
                        Storage::disk('public')->delete($currentLogo);
                    } else {
                        throw $e;
                    }
                }
            }

            Setting::updateOrCreate(
                ['key' => 'brand_logo'],
                ['value' => null]
            );
        }
        return redirect()->back()->with('success', 'Brand logo removed successfully!');
    } catch (\Exception $e) {
        \Illuminate\Support\Facades\Log::error('Brand logo deletion error: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Failed to delete brand logo: ' . $e->getMessage());
    }
})->name('admin.settings.remove-logo');

// User Management
Route::get('/users', \App\Livewire\Admin\UserManagement::class)->name('admin.users.index');

Route::get('/users/create', function () {
    $roles = \App\Models\Role::all();
    return view('admin.users.create', compact('roles'));
})->name('admin.users.create');

Route::post('/users', function () {
    $validated = request()->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8',
        'phone' => 'nullable|string|max:20',
        'role' => 'required|exists:roles,slug',
    ]);

    $user = \App\Models\User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => bcrypt($validated['password']),
        'phone' => $validated['phone'],
        'user_type' => \App\Models\User::TYPE_EMPLOYEE,
        'role' => $validated['role'],
    ]);

    // Sync with the new role system
    $roleModel = \App\Models\Role::where('slug', $validated['role'])->first();
    if ($roleModel) {
        $user->roles()->sync([$roleModel->id]);
    }

    return redirect()->route('admin.users.index')->with('success', 'Employee created successfully!');
})->name('admin.users.store');

Route::get('/roles', \App\Livewire\Admin\RoleManagement::class)->name('admin.roles.index');
Route::get('/categories', \App\Livewire\Admin\CategoryManagement::class)->name('admin.categories.index');

    // Customer Management
Route::get('/customers', function () {
    $customers = \App\Models\User::where('user_type', \App\Models\User::TYPE_CUSTOMER)->paginate(20);
    return view('admin.customers.index', compact('customers'));
})->name('admin.customers.index');

// POS Routes
Route::get('/pos/new', \App\Livewire\Admin\Pos\NewSale::class)->name('admin.pos.new');
Route::get('/pos/history', \App\Livewire\Admin\Pos\History::class)->name('admin.pos.history');

// Pre-Order Routes
Route::get('/pre-orders', \App\Livewire\Admin\PreOrders\Index::class)->name('admin.pre-orders.index');

// Product management routes
Route::get('/products', \App\Livewire\Admin\ProductManagement::class)->name('admin.products.index');

Route::get('/products/create', \App\Livewire\Admin\Products\ProductForm::class)->name('admin.products.create');

Route::get('/products/{product}/edit', \App\Livewire\Admin\Products\ProductForm::class)->name('admin.products.edit');

Route::get('/products/{product}/barcode', [\App\Http\Controllers\Admin\BarcodeController::class, 'show'])->name('admin.products.barcode');

Route::get('/stock-alert', \App\Livewire\Admin\StockAlert::class)->name('admin.stock-alert');

Route::delete('/products/{product}', function (Product $product) {
    $product->delete();
    return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully!');
})->name('admin.products.destroy');

// Order management routes
Route::get('/orders', function (\Illuminate\Http\Request $request) {
    $query = Order::with(['user', 'orderItems.product'])
        ->where('order_type', 'regular')
        ->where(function($q) {
            $q->where('source', '!=', 'pos')->orWhereNull('source');
        });

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('id', 'like', "%{$search}%")
              ->orWhere('customer_name', 'like', "%{$search}%")
              ->orWhere('customer_phone', 'like', "%{$search}%")
              ->orWhere('customer_email', 'like', "%{$search}%")
              ->orWhereHas('user', function($q) use ($search) {
                  $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
              });
        });
    }

    $orders = $query->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
        ->orderBy('created_at', 'desc')
        ->paginate(20);
    return view('admin.orders.index', compact('orders'));
})->name('admin.orders.index');

Route::get('/orders/{order}', function (Order $order) {
    $order->load(['user', 'orderItems.product']);
    return view('admin.orders.show', compact('order'));
})->name('admin.orders.show');

Route::patch('/orders/{order}/status', function (Order $order) {
    $validated = request()->validate([
        'status' => 'required|in:pending,confirmed,processing,shipped,delivered,completed,cancelled,returned'
    ]);

    $order->update(['status' => $validated['status']]);

    return redirect()->back()->with('success', 'Order status updated successfully!');
})->name('admin.orders.update-status');
