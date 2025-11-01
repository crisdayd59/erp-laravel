<?php

// database/seeders/RolePermissionSeeder.php
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $perms = [
            // Usuarios
            'users.view','users.create','users.edit','users.delete','users.assign.roles',
            // Catálogos
            'products.view','products.create','products.edit','products.delete',
            'categories.view','categories.create','categories.edit','categories.delete',
            // Compras/Ventas
            'customers.view','suppliers.view',
            'sales.view','sales.create','sales.cancel',
            'purchases.view','purchases.create','purchases.cancel',
            // Reportes
            'reports.view',
        ];

        foreach ($perms as $p) Permission::firstOrCreate(['name' => $p]);

        $admin     = Role::firstOrCreate(['name' => 'admin']);
        $seller    = Role::firstOrCreate(['name' => 'seller']);
        $warehouse = Role::firstOrCreate(['name' => 'warehouse']);

        // Admin todo
        $admin->syncPermissions(Permission::all());

        // Vendedor
        $seller->syncPermissions([
            'customers.view','sales.view','sales.create','sales.cancel','products.view','reports.view',
        ]);

        // Almacén
        $warehouse->syncPermissions([
            'products.view','products.create','products.edit','products.delete',
            'categories.view','categories.create','categories.edit','categories.delete',
            'suppliers.view','purchases.view','purchases.create','purchases.cancel',
        ]);
    }
}
