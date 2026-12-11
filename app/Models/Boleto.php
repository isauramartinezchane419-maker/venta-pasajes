<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * ============================================================================
 * MODELO: Boleto (Asiento individual vendido por salida)
 * ============================================================================
 * Representa la ocupación de un asiento específico (del 1 al 32) en una salida de viaje.
 * Permite gestionar ventas multi-asiento vinculadas a una sola Venta (transacción/boleta).
 */
class Boleto extends Model
{
    use HasFactory;

    protected $table = 'boletos';

    /**
     * Campos asignables:
     */
    protected $fillable = [
        'venta_id',   // ID de la transacción principal en 'ventas'
        'salida_id',  // ID de la salida programada en 'salidas'
        'asiento',    // Número de asiento ocupado (1 al 32)
        'precio',     // Precio unitario cobrado por este asiento
        'estado'      // Estado: 'Confirmado', 'Anulado', etc.
    ];

    /**
     * ============================================================================
     * RELACIONES
     * ============================================================================
     */

    /**
     * Cada boleto pertenece a una Venta principal (comprobante de pago).
     */
    public function venta()
    {
        return $this->belongsTo(Venta::class, 'venta_id');
    }

    /**
     * Cada boleto está asignado a un viaje o Salida programada específica.
     */
    public function salida()
    {
        return $this->belongsTo(Salida::class, 'salida_id');
    }
}
