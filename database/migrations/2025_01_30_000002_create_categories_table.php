<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->text('description')->nullable();
            
            // Para categorías jerárquicas (subcategorías)
            $table->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();
            
            // Imagen
            $table->string('image_url', 255)->nullable();
            
            // Estado y orden
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0)->comment('Orden de visualización');
            
            $table->timestamps();
            $table->softDeletes();
            
            // Índices
            $table->index('parent_id');
            $table->index('slug');
            $table->index('is_active');
            $table->index('sort_order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};