<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * ============================================================================
 * MODELO: Venta (Transacción / Comprobante de Venta de Pasaje)
 * ============================================================================
 * Registra la emisión del comprobante (Boleta Electrónica BV01-XXXXXXX).
 * Vincula al pasajero, la salida de viaje, el cajero que atendió y el método de pago.
 */
class Venta extends Model
{
    use HasFactory;

    protected $table = 'ventas';

    /**
     * Campos asignables:
     */
    protected $fillable = [
        'codigo',          // Código correlativo del comprobante (ej: 'V-00045')
        'salida_id',       // Salida programada de viaje asociada
        'cliente_id',      // Cliente o comprador registrado
        'user_id',         // Cajero / usuario que procesó la venta
        'dni_pasajero',    // Documento de identidad del pasajero que viajará
        'nombre_pasajero', // Nombres y apellidos completos del pasajero
        'metodo_pago',     // 'Efectivo', 'Yape', 'Plin', 'Tarjeta', 'Transferencia'
        'total',           // Importe total cobrado en Soles (S/)
        'estado'           // 'Confirmado', 'Anulado'
    ];

    /**
     * ============================================================================
     * RELACIONES
     * ============================================================================
     */

    /**
     * Toda venta pertenece a una salida programada de viaje.
     */
    public function salida()
    {
        return $this->belongsTo(Salida::class, 'salida_id');
    }

    /**
     * Venta asociada al cliente / titular de compra.
     */
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    /**
     * Venta atendida por un cajero / usuario del sistema.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Una venta puede incluir uno o varios boletos (asientos comprados juntos).
     */
    public function boletos()
    {
        return $this->hasMany(Boleto::class, 'venta_id');
    }
}
