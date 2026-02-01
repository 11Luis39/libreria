<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'product_id', 'location_id', 'type', 'quantity',
        'previous_quantity', 'new_quantity', 'unit_cost',
        'total_cost', 'reference_type', 'reference_id',
        'reference_number', 'user_id', 'notes', 'movement_date',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'previous_quantity' => 'integer',
        'new_quantity' => 'integer',
        'unit_cost' => 'float',
        'total_cost' => 'float',
        'movement_date' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeInLocation($query, int $locationId)
    {
        return $query->where('location_id', $locationId);
    }

    public function scopeForProduct($query, int $productId)
    {
        return $query->where('product_id', $productId);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('movement_date', today());
    }

    public function getTypeLabel(): string
    {
        return match($this->type) {
            'purchase' => 'Compra',
            'sale' => 'Venta',
            'transfer_in' => 'Transferencia (entrada)',
            'transfer_out' => 'Transferencia (salida)',
            'adjustment' => 'Ajuste',
            'return_in' => 'Devolución (entrada)',
            'return_out' => 'Devolución (salida)',
            'damage' => 'Daño',
            'loss' => 'Pérdida',
            'initial' => 'Inventario inicial',
            default => $this->type,
        };
    }

    public function isEntry(): bool
    {
        return $this->quantity > 0;
    }

    public function isExit(): bool
    {
        return $this->quantity < 0;
    }

    public static function record(
        int $productId,
        int $locationId,
        string $type,
        int $quantity,
        int $previousQuantity,
        int $userId,
        ?float $unitCost = null,
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?string $referenceNumber = null,
        ?string $notes = null
    ): self
    {
        return self::create([
            'product_id' => $productId,
            'location_id' => $locationId,
            'type' => $type,
            'quantity' => $quantity,
            'previous_quantity' => $previousQuantity,
            'new_quantity' => $previousQuantity + $quantity,
            'unit_cost' => $unitCost,
            'total_cost' => $unitCost ? abs($quantity) * $unitCost : null,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'reference_number' => $referenceNumber,
            'user_id' => $userId,
            'notes' => $notes,
            'movement_date' => now(),
        ]);
    }
}