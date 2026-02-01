<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->delete();

        $puesto = Location::where('code', 'PUE-001')->first();

        $admin = User::create([
            'name' => 'Administrador',
            'email' => 'admin@libreria.local',
            'password' => Hash::make('admin123'),
            'location_id' => $puesto->id,
            'is_active' => true,
        ]);
        $admin->assignRole('admin');

        $mama = User::create([
            'name' => 'Madre',
            'email' => 'madre@libreria.local',
            'password' => Hash::make('madre123'),
            'location_id' => $puesto->id,
            'is_active' => true,
        ]);
        $mama->assignRole('cashier');

        $this->command->info('✅ Usuarios creados:');
        $this->command->info('   admin@libreria.local → admin123');
        $this->command->info('   madre@libreria.local → madre123');
    }
}