<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        Permission::query()->delete();
        Role::query()->delete();

        $admin = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $cashier = Role::create(['name' => 'cashier', 'guard_name' => 'web']);

        $permissions = [
            'products.view', 'products.create', 'products.edit', 'products.delete',
            'inventory.view', 'inventory.adjust', 'inventory.transfer',
            'sales.create', 'sales.view', 'sales.cancel', 'sales.refund',
            'purchases.create', 'purchases.view', 'purchases.approve', 'purchases.receive',
            'reports.sales', 'reports.inventory', 'reports.financial',
            'settings.users', 'settings.locations', 'settings.system',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission, 'guard_name' => 'web']);
        }

        $admin->givePermissionTo(Permission::all());

        $cashier->givePermissionTo([
            'products.view',
            'inventory.view',
            'sales.create',
            'sales.view',
            'reports.sales',
        ]);

        $this->command->info('✅ Roles y permisos creados correctamente.');
    }
}