<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('location_id')->constrained('locations')->cascadeOnDelete();
            
            // Cantidades
            $table->integer('quantity')->default(0)->comment('Cantidad física total');
            $table->integer('reserved_quantity')->default(0)->comment('Cantidad reservada');
            
            // Costo promedio ponderado
            $table->decimal('average_cost', 12, 2)->default(0.00)->comment('Costo promedio ponderado');
            
            // Ubicación física dentro del almacén (opcional)
            $table->string('aisle', 20)->nullable()->comment('Pasillo');
            $table->string('rack', 20)->nullable()->comment('Estante');
            $table->string('shelf', 20)->nullable()->comment('Nivel');
            $table->string('bin', 20)->nullable()->comment('Compartimento');
            
            // Fechas
            $table->date('last_count_date')->nullable()->comment('Última fecha de conteo físico');
            $table->timestamp('last_movement_date')->nullable()->comment('Último movimiento');
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            
            // Constraint único: un producto solo tiene un registro por ubicación
            $table->unique(['product_id', 'location_id']);
            
            // Índices
            $table->index('product_id');
            $table->index('location_id');
            $table->index('last_movement_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stocks');
    }
};