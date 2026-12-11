<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar caché de permisos
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Módulo Dashboard
            [
                'name' => 'admin.home',
                'descripcion' => 'Ver Dashboard / Panel Principal',
                'modulo' => 'Dashboard'
            ],

            // Módulo Ventas y Boletos
            [
                'name' => 'admin.ventas',
                'descripcion' => 'Taquilla de Venta de Pasajes',
                'modulo' => 'Ventas'
            ],
            [
                'name' => 'admin.ventas.listado',
                'descripcion' => 'Ver Listado de Pasajes Emitidos',
                'modulo' => 'Ventas'
            ],
            [
                'name' => 'admin.ventas.ticket',
                'descripcion' => 'Imprimir / Generar Comprobante Térmico',
                'modulo' => 'Ventas'
            ],
            [
                'name' => 'admin.ventas.anular',
                'descripcion' => 'Anular Venta de Pasajes',
                'modulo' => 'Ventas'
            ],

            // Módulo Clientes / Pasajeros
            [
                'name' => 'admin.clientes',
                'descripcion' => 'Gestionar Clientes / Pasajeros',
                'modulo' => 'Clientes'
            ],

            // Módulo Salidas, Rutas y Flota
            [
                'name' => 'admin.salidas',
                'descripcion' => 'Gestionar Salidas Programadas',
                'modulo' => 'Rutas y Salidas'
            ],
            [
                'name' => 'admin.rutas',
                'descripcion' => 'Gestionar Rutas Interprovinciales',
                'modulo' => 'Rutas y Salidas'
            ],
            [
                'name' => 'admin.buses',
                'descripcion' => 'Gestionar Automóviles',
                'modulo' => 'Rutas y Salidas'
            ],

            // Módulo Administración
            [
                'name' => 'admin.usuarios',
                'descripcion' => 'Gestionar Usuarios',
                'modulo' => 'Administración'
            ],
            [
                'name' => 'admin.roles',
                'descripcion' => 'Gestionar Roles y Permisos',
                'modulo' => 'Administración'
            ],

            // Módulo Reportes
            [
                'name' => 'admin.reportes.ventas',
                'descripcion' => 'Ver Reportes y Estadísticas de Ventas',
                'modulo' => 'Reportes'
            ],
        ];

        foreach ($permissions as $p) {
            Permission::updateOrCreate(
                ['name' => $p['name']],
                [
                    'descripcion' => $p['descripcion'],
                    'modulo' => $p['modulo'],
                    'guard_name' => 'web'
                ]
            );
        }

        // Roles
        $adminRole = Role::firstOrCreate(['name' => 'ADMIN', 'guard_name' => 'web']);
        $vendedorRole = Role::firstOrCreate(['name' => 'VENDEDOR', 'guard_name' => 'web']);
        $cajeroRole = Role::firstOrCreate(['name' => 'CAJERO', 'guard_name' => 'web']);

        // Admin tiene todos los permisos
        $allPermissions = Permission::all();
        $adminRole->syncPermissions($allPermissions);

        // Vendedor tiene permisos de venta, comprobantes y clientes
        $vendedorPermissions = Permission::whereIn('name', [
            'admin.home',
            'admin.ventas',
            'admin.ventas.listado',
            'admin.ventas.ticket',
            'admin.clientes',
        ])->get();
        $vendedorRole->syncPermissions($vendedorPermissions);

        // Cajero
        $cajeroPermissions = Permission::whereIn('name', [
            'admin.home',
            'admin.ventas',
            'admin.ventas.listado',
            'admin.ventas.ticket',
        ])->get();
        $cajeroRole->syncPermissions($cajeroPermissions);

        // Asignar Admin al usuario 1 si existe
        $userAdmin = \App\Models\User::first();
        if ($userAdmin) {
            $userAdmin->syncRoles([$adminRole]);
        }
    }
}

