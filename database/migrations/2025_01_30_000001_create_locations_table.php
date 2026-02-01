<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique()->comment('Código único (PUE-001, ALM-001)');
            $table->string('name', 100)->comment('Nombre de la ubicación');
            $table->enum('type', ['warehouse', 'store', 'branch'])->comment('Tipo: almacén, tienda, sucursal');
            
            // Dirección
            $table->text('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->default('La Paz');
            $table->string('country', 100)->default('Bolivia');
            $table->string('postal_code', 20)->nullable();
            
            // Contacto
            $table->string('phone', 20)->nullable();
            $table->string('email', 100)->nullable();
            
            // Gerente/Encargado
            $table->foreignId('manager_id')->nullable()->constrained('users')->nullOnDelete();
            
            // Estado
            $table->boolean('is_active')->default(true);
            
            // Metadata
            $table->json('opening_hours')->nullable()->comment('Horarios de atención');
            $table->json('metadata')->nullable()->comment('Información adicional');
            
            $table->timestamps();
            $table->softDeletes();
            
            // Índices
            $table->index('code');
            $table->index('type');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};