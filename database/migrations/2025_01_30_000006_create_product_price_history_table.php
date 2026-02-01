<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_price_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            
            // Precios anteriores y nuevos
            $table->decimal('old_cost_price', 12, 2)->nullable();
            $table->decimal('new_cost_price', 12, 2);
            $table->decimal('old_sale_price', 12, 2)->nullable();
            $table->decimal('new_sale_price', 12, 2);
            
            // Razón del cambio
            $table->enum('reason', ['purchase', 'adjustment', 'promotion', 'supplier_change', 'manual'])->default('manual');
            $table->text('notes')->nullable();
            
            // Usuario que hizo el cambio
            $table->foreignId('changed_by')->constrained('users');
            
            // Fecha del cambio
            $table->timestamp('changed_at');
            
            // Índices
            $table->index('product_id');
            $table->index('changed_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_price_history');
    }
};