<?php

namespace App\Models;

//use Illuminate\Database\Eloquent\Attributes\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Location extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'type',
        'address',
        'city',
        'state',
        'country',
        'postal_code',
        'phone',
        'email',
        'manager_id',
        'is_active',
        'opening_hours',
        'metadata',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'opening_hours' => 'json',
        'metadata' => 'json',
    ];

    // ─── RELACIONES ──────────────────────────────────────

    // Gerente de la ubicación
    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    // Usuarios asignados a esta ubicación
    public function users()
    {
        return $this->hasMany(User::class, 'location_id');
    }

    // Productos en stock en esta ubicación
    public function stocks()
    {
        return $this->hasMany(Stock::class, 'location_id');
    }

    // Movimientos de inventario en esta ubicación
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class, 'location_id');
    }

    // ─── SCOPES ──────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    // ─── ACCESORIOS ──────────────────────────────────────

    public function getTypeLabel(): string
    {
        return match($this->type) {
            'warehouse' => 'Almacén',
            'store' => 'Tienda',
            'branch' => 'Sucursal',
            default => $this->type,
        };
    }
}