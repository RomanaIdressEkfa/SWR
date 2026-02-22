<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;
use App\Models\Order;
use App\Models\Product;

// Home page with e-commerce components
Route::get('/', function () {
    return view('home');
})->name('home');

// Cart page
Route::get('/cart', function () {
    return view('cart');
})->name('cart');

// Checkout page
Route::middleware(['auth'])->get('/checkout', function () {
    return view('checkout');
})->name('checkout');

// In Stock Categories
Route::get('/in-stock/categories', function () {
    $categories = \App\Models\Category::all();
    return view('categories.index', ['type' => 'in-stock', 'categories' => $categories]);
})->name('in-stock.categories');

// Pre Order Categories
Route::get('/pre-order/categories', function () {
    $categories = \App\Models\Category::all();
    return view('categories.index', ['type' => 'pre-order', 'categories' => $categories]);
})->name('pre-order.categories');

// In Stock Products by Category
Route::get('/in-stock/{category}', function ($categorySlug) {
    $category = \App\Models\Category::where('slug', $categorySlug)->firstOrFail();

    $query = \App\Models\Product::where('category_id', $category->id)
        // ->where('is_active', true)
        ->where(function($q) {
            $q->where('stock_quantity', '>', 0)
              ->orWhereHas('variants', function($v) {
                  $v->where('stock_quantity', '>', 0);
              });
        });

    if (request()->has('search')) {
        $search = request('search');
        $query->where(function($q) use ($search) {
             $q->where('name', 'like', "%{$search}%")
               ->orWhere('barcode', 'like', "%{$search}%");
        });
    }

    $products = $query->orderBy('created_at', 'desc')->paginate(24);

    return view('products.index', ['products' => $products, 'title' => "In Stock: " . $category->name]);
})->name('in-stock.category');

// Pre Order Products by Category
Route::get('/pre-order/{category}', function ($categorySlug) {
    $category = \App\Models\Category::where('slug', $categorySlug)->firstOrFail();

    $query = \App\Models\Product::where('category_id', $category->id)
        // ->where('is_active', true)
        ->where('stock_quantity', '<=', 0)
        ->whereDoesntHave('variants', function($v) {
            $v->where('stock_quantity', '>', 0);
        });

    if (request()->has('search')) {
        $search = request('search');
        $query->where(function($q) use ($search) {
             $q->where('name', 'like', "%{$search}%")
               ->orWhere('barcode', 'like', "%{$search}%");
        });
    }

    $products = $query->orderBy('created_at', 'desc')->paginate(24);

    return view('products.index', ['products' => $products, 'title' => "Pre Order: " . $category->name]);
})->name('pre-order.category');

// Products page with best sell sorting
Route::get('/products', function () {
    return view('products.index');
})->name('products.index');

// In Stock products
Route::get('/products/in-stock', function () {
    $products = Product::with('category')
        // ->where('is_active', true)
        ->where(function($q) {
            $q->where('stock_quantity', '>', 0)
              ->orWhereHas('variants', function($v) {
                  $v->where('stock_quantity', '>', 0);
              });
        })
        ->orderBy('created_at', 'desc')
        ->paginate(12);
    return view('products.in-stock', compact('products'));
})->name('products.in-stock');

// Pre Order products
Route::get('/products/pre-order', function () {
    $products = Product::with('category')
        ->where('stock_quantity', '<=', 0)
        ->where('is_active', true)
        ->orderBy('created_at', 'desc')
        ->paginate(12);
    return view('products.pre-order', compact('products'));
})->name('products.pre-order');

// Single product view
Route::get('/products/{product}', function (Product $product) {
    $relatedProducts = Product::where('category_id', $product->category_id)
        ->where('id', '!=', $product->id)
        ->limit(4)
        ->get();
    return view('products.show', compact('product', 'relatedProducts'));
})->name('products.show');

// Admin login page
Route::get('/admin/login', function () {
    return view('admin.login');
})->name('admin.login')->middleware(\App\Http\Middleware\NoCache::class);

// Order list page for authenticated users (no dashboard)
Route::middleware(['auth'])->get('/orders', function () {
    $orders = Order::with(['orderItems.product', 'user'])
        ->where('user_id', auth()->id())
        ->orderBy('created_at', 'desc')
        ->paginate(10);

    return view('orders.index', compact('orders'));
})->name('orders.index');

// Admin redirect
Route::get('/admin', function () {
    return redirect('/admin/dashboard');
})->name('admin.redirect');

// Include admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    require __DIR__.'/admin.php';
});

Route::get('/dashboard', function () {
    if (auth()->user()->isEmployee()) {
        return redirect()->route('admin.dashboard');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});
