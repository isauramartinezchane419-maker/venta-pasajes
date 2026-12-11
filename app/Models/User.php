<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles; // <-- [GUÍA DE ROLES] Trait oficial de Spatie para roles y permisos

/**
 * ============================================================================
 * MODELO: User (Usuario del Sistema)
 * ============================================================================
 * Representa a los usuarios que inician sesión (Administradores, Cajeros, etc.).
 * Implementa autenticación nativa de Laravel y gestión de roles/permisos.
 */
class User extends Authenticatable
{
    /**
     * HasFactory: Generación de registros para pruebas o seeders.
     * Notifiable: Notificaciones por correo / base de datos.
     * HasRoles: Agrega métodos como $user->assignRole(), $user->hasRole(), $user->can().
     */
    use HasFactory, Notifiable, HasRoles;

    /**
     * Campos que se pueden asignar masivamente con User::create() o $user->update().
     */
    protected $fillable = [
        'name',      // Nombre completo del usuario / personal
        'user',      // Nombre de usuario de acceso (login)
        'email',     // Correo electrónico único
        'password',  // Contraseña encriptada
        'estado',    // Estado del usuario: 1 = Activo, 0 = Inactivo
    ];

    /**
     * Campos que nunca se devuelven en respuestas JSON (por seguridad).
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casteo automático de atributos.
     * En Laravel 11, 'password' => 'hashed' asegura que se use Hash::make() automáticamente.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * ============================================================================
     * RELACIONES DEL MODELO
     * ============================================================================
     */

    /**
     * Un usuario (cajero/vendedor) puede registrar múltiples ventas de pasajes.
     */
    public function ventas()
    {
        return $this->hasMany(Venta::class, 'user_id');
    }
}
