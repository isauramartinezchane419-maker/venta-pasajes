<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create roles
        $roleAdmin = Role::firstOrCreate(['name' => 'Admin']);
        $roleVendedor = Role::firstOrCreate(['name' => 'Vendedor']);

        // Create admin user
        $user = User::firstOrCreate(
            ['user' => 'admin'],
            [
                'name' => 'Administrador',
                'email' => 'admin@pasajes.com',
                'password' => Hash::make('123456'),
                'estado' => '1',
            ]
        );

        $user->assignRole($roleAdmin);
    }
}