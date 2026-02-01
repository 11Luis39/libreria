<?php

namespace  Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::query()->delete();

        // Principales
        $escritura = Category::create(['name' => 'Escritura', 'slug' => 'escritura', 'is_active' => true, 'sort_order' => 1]);
        $cuadernos = Category::create(['name' => 'Cuadernos y Papelería', 'slug' => 'cuadernos-y-papeleria', 'is_active' => true, 'sort_order' => 2]);
        $utiles = Category::create(['name' => 'Útiles Escolares', 'slug' => 'utiles-escolares', 'is_active' => true, 'sort_order' => 3]);
        $mochilas = Category::create(['name' => 'Mochilas y Bolsos', 'slug' => 'mochilas-y-bolsos', 'is_active' => true, 'sort_order' => 4]);
        $arte = Category::create(['name' => 'Arte y Manualidades', 'slug' => 'arte-y-manualidades', 'is_active' => true, 'sort_order' => 5]);
        $otros = Category::create(['name' => 'Otros', 'slug' => 'otros', 'is_active' => true, 'sort_order' => 6]);

        // Sub: Escritura
        Category::create(['name' => 'Lápices', 'slug' => 'lapices', 'parent_id' => $escritura->id, 'is_active' => true, 'sort_order' => 1]);
        Category::create(['name' => 'Lapiceros', 'slug' => 'lapiceros', 'parent_id' => $escritura->id, 'is_active' => true, 'sort_order' => 2]);
        Category::create(['name' => 'Marcadores', 'slug' => 'marcadores', 'parent_id' => $escritura->id, 'is_active' => true, 'sort_order' => 3]);

        // Sub: Cuadernos
        Category::create(['name' => 'Cuadernos', 'slug' => 'cuadernos', 'parent_id' => $cuadernos->id, 'is_active' => true, 'sort_order' => 1]);
        Category::create(['name' => 'Hojas', 'slug' => 'hojas', 'parent_id' => $cuadernos->id, 'is_active' => true, 'sort_order' => 2]);
        Category::create(['name' => 'Carpetas', 'slug' => 'carpetas', 'parent_id' => $cuadernos->id, 'is_active' => true, 'sort_order' => 3]);

        // Sub: Útiles
        Category::create(['name' => 'Reglas y Medición', 'slug' => 'reglas-y-medicion', 'parent_id' => $utiles->id, 'is_active' => true, 'sort_order' => 1]);
        Category::create(['name' => 'Tijeras y Corte', 'slug' => 'tijeras-y-corte', 'parent_id' => $utiles->id, 'is_active' => true, 'sort_order' => 2]);
        Category::create(['name' => 'Goma y Pegamento', 'slug' => 'goma-y-pegamento', 'parent_id' => $utiles->id, 'is_active' => true, 'sort_order' => 3]);

        // Sub: Mochilas
        Category::create(['name' => 'Mochilas', 'slug' => 'mochilas', 'parent_id' => $mochilas->id, 'is_active' => true, 'sort_order' => 1]);
        Category::create(['name' => 'Estuches', 'slug' => 'estuches', 'parent_id' => $mochilas->id, 'is_active' => true, 'sort_order' => 2]);

        $this->command->info('✅ Categorías creadas: 6 principales + 11 subcategorías.');
    }
}