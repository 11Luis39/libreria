<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        Brand::query()->delete();

        $brands = [
            ['name' => 'Staedtler',     'slug' => 'staedtler'],
            ['name' => 'Faber Castell', 'slug' => 'faber-castell'],
            ['name' => 'Pilot',         'slug' => 'pilot'],
            ['name' => 'BIC',           'slug' => 'bic'],
            ['name' => 'Acco',          'slug' => 'acco'],
            ['name' => 'Crayola',       'slug' => 'crayola'],
            ['name' => 'Mead',          'slug' => 'mead'],
            ['name' => 'Sanford',       'slug' => 'sanford'],
            ['name' => 'Koh-i-noor',    'slug' => 'koh-i-noor'],
            ['name' => 'Pelikan',       'slug' => 'pelikan'],
            ['name' => 'Sin marca',     'slug' => 'sin-marca'],
        ];

        foreach ($brands as $brand) {
            Brand::create(['name' => $brand['name'], 'slug' => $brand['slug'], 'is_active' => true]);
        }

        $this->command->info('✅ Marcas creadas correctamente.');
    }
}