<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'abbreviation', 'type',
    ];

    public function products()
    {
        return $this->hasMany(Product::class, 'unit_id');
    }

    public function getLabel(): string
    {
        return "{$this->name} ({$this->abbreviation})";
    }
}