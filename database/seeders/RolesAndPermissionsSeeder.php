<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        // Permisos de ejemplo
        Permission::firstOrCreate(['name' => 'ver reportes', 'guard_name' => 'web']);

        // Rol admin
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->givePermissionTo(['ver reportes']);

        // Usuario admin
        $user = User::firstOrCreate(
            ['email' => 'admin@erp.test'],
            ['name' => 'Admin ERP', 'password' => bcrypt('password')]
        );
        $user->syncRoles(['admin']);
    }
}
