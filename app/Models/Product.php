<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'sku', 'barcode', 'name', 'slug', 'description',
        'short_description', 'category_id', 'brand_id', 'unit_id',
        'units_per_package', 'cost_price', 'sale_price',
        'wholesale_price', 'wholesale_min_quantity',
        'tax_rate', 'tax_included', 'track_inventory',
        'minimum_stock', 'maximum_stock', 'reorder_quantity',
        'weight', 'dimensions', 'color', 'size',
        'image_url', 'images', 'is_active', 'is_featured', 'is_new',
    ];

    protected $casts = [
        'cost_price' => 'float',
        'sale_price' => 'float',
        'wholesale_price' => 'float',
        'tax_rate' => 'float',
        'tax_included' => 'boolean',
        'track_inventory' => 'boolean',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'is_new' => 'boolean',
        'images' => 'json',
        'weight' => 'float',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    public function priceHistory()
    {
        return $this->hasMany(ProductPriceHistory::class)->orderByDesc('changed_at');
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeSearch($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
              ->orWhere('sku', 'LIKE', "%{$search}%")
              ->orWhere('barcode', 'LIKE', "%{$search}%");
        });
    }

    public static function generateSlug(string $name): string
    {
        $slug = \Illuminate\Support\Str::slug($name);
        $original = $slug;
        $counter = 2;

        while (self::where('slug', $slug)->exists()) {
            $slug = "{$original}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    public static function generateSku(): string
    {
        $lastProduct = self::orderByDesc('id')->first();
        $number = $lastProduct ? $lastProduct->id + 1 : 1;
        return 'SKU-' . str_pad($number, 5, '0', STR_PAD_LEFT);
    }

    public function getStockIn(int $locationId): ?Stock
    {
        return $this->stocks->where('location_id', $locationId)->first();
    }

    public function getAvailableQuantityIn(int $locationId): int
    {
        $stock = $this->getStockIn($locationId);
        return $stock ? ($stock->quantity - $stock->reserved_quantity) : 0;
    }

    public function getTotalStock(): int
    {
        return $this->stocks->sum('quantity');
    }

    public function isLowStock(int $locationId): bool
    {
        return $this->getAvailableQuantityIn($locationId) <= $this->minimum_stock;
    }

    public function updatePrice(float $newCostPrice, float $newSalePrice, int $userId, string $reason = 'manual', ?string $notes = null): void
    {
        if ($this->cost_price != $newCostPrice || $this->sale_price != $newSalePrice) {
            ProductPriceHistory::create([
                'product_id' => $this->id,
                'old_cost_price' => $this->cost_price,
                'new_cost_price' => $newCostPrice,
                'old_sale_price' => $this->sale_price,
                'new_sale_price' => $newSalePrice,
                'reason' => $reason,
                'notes' => $notes,
                'changed_by' => $userId,
                'changed_at' => now(),
            ]);

            $this->update([
                'cost_price' => $newCostPrice,
                'sale_price' => $newSalePrice,
            ]);
        }
    }

    public function getPriceWithTax(): float
    {
        if ($this->tax_included) {
            return $this->sale_price;
        }
        return $this->sale_price * (1 + ($this->tax_rate / 100));
    }
}