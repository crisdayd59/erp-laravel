<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        /*User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);*/
        $this->call(RolesAndPermissionsSeeder::class);
        $this->call([RbacSeeder::class, ]);

        // AdminUserSeeder::class, // si tienes uno
        
        // Usuario administrador por defecto
        $admin = \App\Models\User::firstOrCreate(
            ['email' => 'admin@erp.test'],
            ['name' => 'Admin ERP', 'password' => bcrypt('password')]
        );
        $admin->assignRole('admin');
    }
}
