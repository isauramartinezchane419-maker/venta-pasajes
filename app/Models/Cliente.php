<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * ============================================================================
 * MODELO: Cliente (Pasajero / Comprador registrado)
 * ============================================================================
 * Guarda los datos de filiación del cliente para agilizar la venta de pasajes
 * y generar los comprobantes electrónicos con DNI o RUC.
 */
class Cliente extends Model
{
    use HasFactory;

    protected $table = 'clientes';

    /**
     * Campos asignables:
     */
    protected $fillable = [
        'tipo_documento', // Tipo de documento: DNI, RUC, Pasaporte, C.E.
        'documento',      // Número del documento de identidad
        'nombres',        // Nombres completos
        'apellidos',      // Apellidos completos
        'celular',        // Teléfono o WhatsApp de contacto
        'email',          // Correo para envío digital del ticket
        'direccion',      // Domicilio del pasajero
        'estado'          // Estado: 1 = Activo, 0 = Inactivo
    ];

    /**
     * ============================================================================
     * RELACIONES
     * ============================================================================
     */

    /**
     * Un cliente puede tener un histórico de múltiples compras de pasajes.
     */
    public function ventas()
    {
        return $this->hasMany(Venta::class, 'cliente_id');
    }
}
