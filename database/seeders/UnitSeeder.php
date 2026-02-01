<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        Unit::query()->delete();

        $units = [
            ['name' => 'Unidad',    'abbreviation' => 'u',   'type' => 'basic'],
            ['name' => 'Caja',      'abbreviation' => 'cj',  'type' => 'basic'],
            ['name' => 'Paquete',   'abbreviation' => 'pq',  'type' => 'basic'],
            ['name' => 'Docena',    'abbreviation' => 'doc', 'type' => 'basic'],
            ['name' => 'Resma',     'abbreviation' => 'rm',  'type' => 'basic'],
            ['name' => 'Millar',    'abbreviation' => 'mil', 'type' => 'basic'],
            ['name' => 'Set',       'abbreviation' => 'set', 'type' => 'basic'],
            ['name' => 'Metro',     'abbreviation' => 'm',   'type' => 'basic'],
            ['name' => 'Litro',     'abbreviation' => 'l',   'type' => 'basic'],
            ['name' => 'Kilogramo', 'abbreviation' => 'kg',  'type' => 'basic'],
        ];

        foreach ($units as $unit) {
            Unit::create($unit);
        }

        $this->command->info('✅ Unidades de medida creadas.');
    }
}