<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->unique()->comment('Unidad, Caja, Paquete, Docena, etc.');
            $table->string('abbreviation', 10)->unique()->comment('u, cj, pq, doc');
            $table->enum('type', ['basic', 'compound'])->default('basic');
            $table->timestamps();
            
            // Índices
            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};