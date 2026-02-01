<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            
            // Producto y ubicación
            $table->foreignId('product_id')->constrained('products');
            $table->foreignId('location_id')->constrained('locations');
            
            // Tipo de movimiento
            $table->enum('type', [
                'purchase',
                'sale',
                'transfer_in',
                'transfer_out',
                'adjustment',
                'return_in',
                'return_out',
                'damage',
                'loss',
                'initial'
            ]);
            
            // Cantidades
            $table->integer('quantity')->comment('Positivo para entrada, Negativo para salida');
            $table->integer('previous_quantity')->comment('Cantidad antes del movimiento');
            $table->integer('new_quantity')->comment('Cantidad después del movimiento');
            
            // Costos
            $table->decimal('unit_cost', 12, 2)->nullable()->comment('Costo unitario del movimiento');
            $table->decimal('total_cost', 12, 2)->nullable()->comment('Costo total del movimiento');
            
            // Referencia al documento origen
            $table->string('reference_type', 50)->nullable()->comment('Sale, Purchase, Transfer, etc.');
            $table->unsignedBigInteger('reference_id')->nullable()->comment('ID del documento');
            $table->string('reference_number', 50)->nullable()->comment('Número del documento');
            
            // Usuario y notas
            $table->foreignId('user_id')->constrained('users')->comment('Usuario que realizó el movimiento');
            $table->text('notes')->nullable()->comment('Notas adicionales');
            
            // Fecha del movimiento
            $table->timestamp('movement_date')->useCurrent()->comment('Fecha del movimiento');
            $table->timestamp('created_at')->useCurrent();
            
            // Índices
            $table->index(['product_id', 'location_id']);
            $table->index('type');
            $table->index(['reference_type', 'reference_id']);
            $table->index('movement_date');
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};