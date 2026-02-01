<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        Location::query()->delete();

        Location::create([
            'code' => 'PUE-001',
            'name' => 'Puesto - Mercado Fortaleza',
            'type' => 'store',
            'address' => 'Mercado Fortaleza',
            'city' => 'Santa Cruz',
            'state' => 'Santa Cruz',
            'country' => 'Bolivia',
            'is_active' => true,
        ]);

        Location::create([
            'code' => 'ALM-001',
            'name' => 'Almacén - Santa Cruz',
            'type' => 'warehouse',
            'address' => 'Almacén Santa Cruz',
            'city' => 'Santa Cruz',
            'state' => 'Santa Cruz',
            'country' => 'Bolivia',
            'is_active' => true,
        ]);

        $this->command->info('✅ Ubicaciones creadas: Puesto Mercado Fortaleza y Almacén Santa Cruz.');
    }
}