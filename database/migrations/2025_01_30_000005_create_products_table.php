<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            
            // Identificación
            $table->string('sku', 50)->unique()->comment('Código único del producto');
            $table->string('barcode', 100)->unique()->nullable()->comment('Código de barras');
            $table->string('name', 200);
            $table->string('slug', 200)->unique();
            $table->text('description')->nullable();
            $table->string('short_description', 500)->nullable();
            
            // Clasificación
            $table->foreignId('category_id')->constrained('categories');
            $table->foreignId('brand_id')->nullable()->constrained('brands')->nullOnDelete();
            
            // Unidades
            $table->foreignId('unit_id')->constrained('units')->comment('Unidad de medida base');
            $table->integer('units_per_package')->default(1)->comment('Unidades por paquete/caja');
            
            // Precios (precio actual)
            $table->decimal('cost_price', 12, 2)->comment('Precio de costo actual');
            $table->decimal('sale_price', 12, 2)->comment('Precio de venta unitario');
            $table->decimal('wholesale_price', 12, 2)->nullable()->comment('Precio por mayor');
            $table->integer('wholesale_min_quantity')->nullable()->comment('Cantidad mínima para mayoreo');
            
            // Impuestos
            $table->decimal('tax_rate', 5, 2)->default(0.00)->comment('Porcentaje de impuesto');
            $table->boolean('tax_included')->default(false)->comment('Si el precio incluye impuestos');
            
            // Control de inventario
            $table->boolean('track_inventory')->default(true)->comment('Si se controla el inventario');
            $table->integer('minimum_stock')->default(0)->comment('Stock mínimo (alerta)');
            $table->integer('maximum_stock')->default(0)->comment('Stock máximo');
            $table->integer('reorder_quantity')->default(0)->comment('Cantidad sugerida para reorden');
            
            // Información adicional
            $table->decimal('weight', 8, 2)->nullable()->comment('Peso en gramos');
            $table->string('dimensions', 50)->nullable()->comment('Dimensiones (largo x ancho x alto)');
            $table->string('color', 50)->nullable();
            $table->string('size', 50)->nullable();
            
            // Imágenes
            $table->string('image_url', 255)->nullable()->comment('Imagen principal');
            $table->json('images')->nullable()->comment('Array de URLs de imágenes');
            
            // Estados
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false)->comment('Producto destacado');
            $table->boolean('is_new')->default(false)->comment('Producto nuevo');
            
            $table->timestamps();
            $table->softDeletes();
            
            // Índices
            $table->index('sku');
            $table->index('barcode');
            $table->index('category_id');
            $table->index('brand_id');
            $table->index('is_active');
            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};