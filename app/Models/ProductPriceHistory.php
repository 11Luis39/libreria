<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductPriceHistory extends Model
{
    use HasFactory;

    protected $table = 'product_price_history';
    public $timestamps = false;

    protected $fillable = [
        'product_id', 'old_cost_price', 'new_cost_price',
        'old_sale_price', 'new_sale_price', 'reason',
        'notes', 'changed_by', 'changed_at',
    ];

    protected $casts = [
        'old_cost_price' => 'float',
        'new_cost_price' => 'float',
        'old_sale_price' => 'float',
        'new_sale_price' => 'float',
        'changed_at' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    public function getReasonLabel(): string
    {
        return match($this->reason) {
            'purchase' => 'Compra',
            'adjustment' => 'Ajuste',
            'promotion' => 'Promoción',
            'supplier_change' => 'Cambio de proveedor',
            'manual' => 'Manual',
            default => $this->reason,
        };
    }

    public function getCostDifference(): float
    {
        return $this->new_cost_price - ($this->old_cost_price ?? 0);
    }

    public function getSaleDifference(): float
    {
        return $this->new_sale_price - ($this->old_sale_price ?? 0);
    }
}