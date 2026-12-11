<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

/**
 * ============================================================================
 * PROVEEDOR DE SERVICIOS: AppServiceProvider
 * ============================================================================
 * Configura los servicios centrales de arranque de Laravel.
 * Aquí configuramos la regla maestra de SUPER-ADMINISTRADOR de Spatie Laravel Permission.
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Registro de servicios (enlace en el contenedor de dependencias).
     */
    public function register(): void
    {
        //
    }

    /**
     * Inicialización de servicios al arrancar cada petición HTTP.
     */
    public function boot(): void
    {
        /**
         * ============================================================================
         * [GUÍA DE ROLES Y PERMISOS] REGLA SUPER-ADMINISTRADOR (Gate::before)
         * ============================================================================
         * ¿Cómo funciona?
         * Antes de que Laravel evalúe cualquier directiva @can('...') en las vistas Blade
         * o en los controladores (ej. $this->authorize(...)), se ejecuta esta función.
         *
         * Si el usuario autenticado tiene el rol 'ADMIN', 'ADMINISTRADOR' o 'SUPERADMIN':
         * -> Retorna `true` inmediatamente: tiene acceso garantizado a TODOS los módulos
         *    del sistema sin importar si un permiso individual fue desmarcado por error.
         * 
         * Si no es Admin (ej. es 'CAJERO'):
         * -> Retorna `null`: Laravel pasa a verificar los permisos específicos asignados
         *    a su rol en la tabla `role_has_permissions`.
         */
        Gate::before(function ($user, $ability) {
            $userRole = strtolower($user->roles->first()?->name ?? '');
            if (in_array($userRole, ['admin', 'administrador', 'superadmin'])) {
                return true; // Super-Admin con acceso irrestricto
            }
            return null; // Continuar con la comprobación habitual de permisos
        });
    }
}
