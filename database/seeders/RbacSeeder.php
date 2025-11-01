<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        // --- Roles base del ERP
        $roles = [
            'admin',        // todo acceso
            'manager',      // líder
            'seller',       // ventas
            'purchaser',    // compras
            'accountant',   // contabilidad
            'viewer',       // solo lectura
        ];

        foreach ($roles as $r) {
            Role::firstOrCreate(['name' => $r, 'guard_name' => 'web']);
        }

        // --- Permisos por pantalla/acción (puedes añadir más cuando avances cada módulo)
        $perms = [
            // Seguridad
            'users.view','users.create','users.update','users.delete',
            'roles.view','roles.create','roles.update','roles.delete',

            // Ventas
            'sales.view','sales.create','sales.update','sales.delete',

            // Compras
            'purchases.view','purchases.create','purchases.update','purchases.delete',

            // Inventario
            'inventory.view','inventory.adjust',

            // Contabilidad
            'accounting.view','accounting.post',

            // Reportes y Configuración
            'reports.view','settings.update',
        ];

        foreach ($perms as $p) {
            Permission::firstOrCreate(['name' => $p, 'guard_name' => 'web']);
        }

        // --- El rol admin recibe todos los permisos
        $admin = Role::where('name', 'admin')->first();
        if ($admin) {
            $admin->syncPermissions(Permission::all());
        }
    }
}
