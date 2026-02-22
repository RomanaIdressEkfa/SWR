<?php

namespace App\Livewire\Admin\Products;

use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Size;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProductForm extends Component
{
    use WithFileUploads;

    public ?Product $product = null;

    // Product Fields
    public $name;
    public $category_id;
    public $purchase_price;
    public $price;
    public $sale_price;
    public $stock_quantity; // Global/Fallback stock
    public $description;
    public $barcode; // Barcode field
    public $newImages = []; // For file uploads
    public $temporaryImages = []; // Temporary holder for uploads
    public $existingImages = []; // Display existing
    public $iteration = 0; // To reset file input

    // Variant Fields
    public $variants = []; // Array of ['color' => '', 'size' => '', 'stock_quantity' => 0]

    // Listeners for deep updates
    protected $listeners = [
        'refreshAttributes' => '$refresh',
        'colorAdded' => '$refresh',
        'sizeAdded' => '$refresh'
    ];

    public function updatedTemporaryImages()
    {
        $this->validate([
            'temporaryImages.*' => 'image|max:2048',
        ]);

        foreach ($this->temporaryImages as $image) {
            $this->newImages[] = $image;
        }

        $this->temporaryImages = [];
        $this->iteration++;
    }

    public function updatedVariants($value, $key)
    {
        // If stock quantity of any variant is updated, recalculate global stock
        if (Str::endsWith($key, '.stock_quantity')) {
            $this->calculateGlobalStock();
        }
    }

    public function calculateGlobalStock()
    {
        if (!empty($this->variants)) {
            $totalStock = 0;
            foreach ($this->variants as $variant) {
                $totalStock += (int) ($variant['stock_quantity'] ?? 0);
            }
            $this->stock_quantity = $totalStock;
        }
    }

    // UI States
    // Modals are now handled by wire-elements/modal

    protected function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'purchase_price' => 'nullable|numeric|min:0',
            'price' => 'nullable|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'description' => 'required|string',
            // 'barcode' => 'nullable|string|max:255|unique:products,barcode,' . ($this->product->id ?? 'NULL'),
            'newImages.*' => 'image|max:2048', // 2MB Max
            'variants.*.stock_quantity' => 'required|integer|min:0',
        ];

        foreach ($this->variants as $index => $variant) {
            $rules["variants.{$index}.color"] = "nullable|string";
            $rules["variants.{$index}.size"] = "nullable|string";
        }

        return $rules;
    }

    public function mount(Product $product = null)
    {
        if ($product && $product->exists) {
            $this->product = $product;
            $this->name = $product->name;
            $this->category_id = $product->category_id;
            $this->purchase_price = $product->purchase_price;
            $this->price = $product->price;
            $this->sale_price = $product->sale_price;
            $this->stock_quantity = $product->stock_quantity;
            $this->description = $product->description;
            $this->barcode = $product->barcode;
            $this->existingImages = $product->images ?? ($product->image ? [$product->image] : []);

            // Load Variants
            foreach ($product->variants as $variant) {
                $this->variants[] = [
                    'id' => $variant->id,
                    'temp_id' => (string) Str::uuid(),
                    'color' => $variant->color,
                    'size' => $variant->size,
                    'stock_quantity' => $variant->stock_quantity,
                ];
            }
        }
    }

    public function addVariant()
    {
        $this->variants[] = [
            'temp_id' => (string) Str::uuid(),
            'color' => '',
            'size' => '',
            'stock_quantity' => 0
        ];
        $this->calculateGlobalStock();
    }

    public function removeVariant($index)
    {
        unset($this->variants[$index]);
        $this->variants = array_values($this->variants);
        $this->calculateGlobalStock();
    }

    public function removeImage($index)
    {
        if (isset($this->existingImages[$index])) {
            unset($this->existingImages[$index]);
            $this->existingImages = array_values($this->existingImages);
        }
    }

    public function removeNewImage($index)
    {
        if (isset($this->newImages[$index])) {
            unset($this->newImages[$index]);
            $this->newImages = array_values($this->newImages);
        }
    }

    public function generateUniqueBarcode()
    {
        do {
            $barcode = (string) mt_rand(100000000000, 999999999999); // 12 digit number
        } while (Product::where('barcode', $barcode)->exists());

        return $barcode;
    }

    public function save()
    {
        try {
            $this->validate();
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('swal', [
                'title' => 'Validation Error',
                'text' => 'Please check the form for errors.',
                'icon' => 'error',
                'toast' => true,
                'position' => 'top-end',
                'timer' => 3000,
                'showConfirmButton' => false
            ]);
            throw $e;
        }

        // Check for duplicate slug
        $slug = Str::slug($this->name);
        if (Product::where('slug', $slug)->where('id', '!=', $this->product->id ?? null)->exists()) {
            $this->addError('name', 'The product name (slug) has already been taken.');
            $this->dispatch('swal', [
                'title' => 'Validation Error',
                'text' => 'The product name (slug) has already been taken.',
                'icon' => 'error',
                'toast' => true,
                'position' => 'top-end',
                'timer' => 3000,
                'showConfirmButton' => false
            ]);
            return;
        }

        try {
            if (empty($this->barcode)) {
                $this->barcode = $this->generateUniqueBarcode();
            }

            $imagePaths = $this->existingImages;

            // Upload new images
            if (!empty($this->newImages)) {
                foreach ($this->newImages as $image) {
                    $path = $image->store('products', 'cloudinary');
                    $imagePaths[] = Storage::disk('cloudinary')->url($path);
                }
            }

            $mainImage = !empty($imagePaths) ? $imagePaths[0] : 'https://via.placeholder.com/300x300?text=No+Image';

            $data = [
                'name' => $this->name,
                'slug' => $slug,
                'category_id' => $this->category_id,
                'price' => $this->price,
                'sale_price' => $this->sale_price,
                'stock_quantity' => $this->stock_quantity,
                'description' => $this->description,
                'barcode' => $this->barcode,
                'image' => $mainImage,
                'images' => !empty($imagePaths) ? $imagePaths : null,
                // Update legacy color/size fields from first variant or null
                'color' => $this->variants[0]['color'] ?? null,
                'size' => $this->variants[0]['size'] ?? null,
            ];

            if (auth()->user()->can('products.purchase_price.edit')) {
                $data['purchase_price'] = $this->purchase_price;
            }

            if ($this->product) {
                $this->product->update($data);
            } else {
                $this->product = Product::create($data);
            }

            // Sync Variants
            $currentVariantIds = collect($this->variants)->pluck('id')->filter()->toArray();
            $this->product->variants()->whereNotIn('id', $currentVariantIds)->delete();

            foreach ($this->variants as $variantData) {
                if (isset($variantData['id'])) {
                    ProductVariant::where('id', $variantData['id'])->update([
                        'color' => $variantData['color'],
                        'size' => $variantData['size'],
                        'stock_quantity' => $variantData['stock_quantity'],
                    ]);
                } else {
                    $this->product->variants()->create([
                        'color' => $variantData['color'],
                        'size' => $variantData['size'],
                        'stock_quantity' => $variantData['stock_quantity'],
                    ]);
                }
            }

            session()->flash('success', 'Product saved successfully!');
            return redirect()->route('admin.products.index');

        } catch (\Exception $e) {
            $this->dispatch('swal', [
                'title' => 'Error',
                'text' => 'An error occurred while saving the product: ' . $e->getMessage(),
                'icon' => 'error',
                'toast' => true,
                'position' => 'top-end',
                'timer' => 3000,
                'showConfirmButton' => false
            ]);
        }
    }

    public function render()
    {
        return view('livewire.admin.products.product-form', [
            'categories' => Category::all(),
            'colors' => Color::orderBy('name')->get(),
            'sizes' => Size::orderBy('name')->get(),
        ])->layout('layouts.admin');
    }
}
