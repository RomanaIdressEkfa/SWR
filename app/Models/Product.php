<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'purchase_price',
        'price',
        'sale_price',
        'image',
        'images',
        'stock_quantity',
        'category_id',
        'is_active',
        'color',
        'size',
        'total_sold',
        'views',
        'barcode',
        'is_featured',
        'alert_quantity',
    ];

    protected $casts = [
        'purchase_price' => 'decimal:2',
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'images' => 'array',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function isInStock(): bool
    {
        return $this->stock_quantity > 0 || $this->variants()->sum('stock_quantity') > 0;
    }

    public function getTotalStock(): int
    {
        $variantStock = $this->variants()->sum('stock_quantity');
        return $variantStock > 0 ? $variantStock : $this->stock_quantity;
    }

    public function getStatusText(): string
    {
        return $this->isInStock() ? 'In Stock' : 'Out of Stock';
    }

    public function getStatusClass(): string
    {
        return $this->isInStock() ? 'text-green-600' : 'text-red-600';
    }

    public function getAvailableColors(): array
    {
        if ($this->variants()->exists()) {
            return $this->variants()
                ->whereNotNull('color')
                ->where('color', '!=', '')
                ->distinct()
                ->pluck('color')
                ->toArray();
        }
        return $this->color ? array_map('trim', explode(',', $this->color)) : [];
    }

    public function getAvailableSizes(): array
    {
        if ($this->variants()->exists()) {
            return $this->variants()
                ->whereNotNull('size')
                ->where('size', '!=', '')
                ->distinct()
                ->pluck('size')
                ->toArray();
        }
        return $this->size ? array_map('trim', explode(',', $this->size)) : [];
    }
}
