<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'product_id', 'location_id', 'quantity',
        'reserved_quantity', 'average_cost',
        'aisle', 'rack', 'shelf', 'bin',
        'last_count_date', 'last_movement_date',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'reserved_quantity' => 'integer',
        'average_cost' => 'float',
        'last_count_date' => 'date',
        'last_movement_date' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function getAvailableQuantity(): int
    {
        return $this->quantity - $this->reserved_quantity;
    }

    public function hasSufficientStock(int $requiredQuantity): bool
    {
        return $this->getAvailableQuantity() >= $requiredQuantity;
    }

    public function isLowStock(): bool
    {
        $product = $this->product;
        return $product ? $this->getAvailableQuantity() <= $product->minimum_stock : false;
    }

    public function increase(int $quantity, float $unitCost = 0): void
    {
        $oldQuantity = $this->quantity;
        $newQuantity = $oldQuantity + $quantity;

        if ($unitCost > 0 && $newQuantity > 0) {
            $this->average_cost = (($oldQuantity * $this->average_cost) + ($quantity * $unitCost)) / $newQuantity;
        }

        $this->quantity = $newQuantity;
        $this->last_movement_date = now();
        $this->save();
    }

    public function decrease(int $quantity): void
    {
        $this->quantity = max(0, $this->quantity - $quantity);
        $this->last_movement_date = now();
        $this->save();
    }

    public function reserve(int $quantity): bool
    {
        if ($this->getAvailableQuantity() < $quantity) {
            return false;
        }
        $this->reserved_quantity += $quantity;
        $this->save();
        return true;
    }

    public function unreserve(int $quantity): void
    {
        $this->reserved_quantity = max(0, $this->reserved_quantity - $quantity);
        $this->save();
    }
}