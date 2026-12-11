<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * ============================================================================
 * MODELO: Salida (Salidas Programadas / Itinerario de Viaje)
 * ============================================================================
 * Representa el viaje programado en fecha y hora específica, asignando:
 * - Un bus de la flota (con capacidad estandarizada de 32 Asientos).
 * - Una ruta de viaje (ej. Lima - Huánuco).
 * - Un precio por asiento, chofer y horario de partida.
 */
class Salida extends Model
{
    use HasFactory;

    protected $table = 'salidas';

    /**
     * Campos asignables:
     */
    protected $fillable = [
        'codigo',        // Código único de viaje (ej: 'SAL-00012')
        'ruta_id',       // ID de la ruta en la tabla 'rutas'
        'bus_id',        // ID del bus asignado en la tabla 'buses'
        'ruta_nombre',   // Nombre descriptivo (ej: 'LIMA -> HUANUCO')
        'bus_nombre',    // Identificador del bus (ej: 'Bus 01 [ABC-123]')
        'fecha',         // Fecha de salida del viaje (YYYY-MM-DD)
        'hora_salida',   // Hora de partida (ej: '10:00 PM')
        'hora_llegada',  // Hora estimada de arribo (ej: '06:00 AM')
        'precio',        // Tarifa del pasaje para esta salida
        'chofer',        // Nombre del conductor asignado
        'estado'         // Estado: 'Programado', 'En Ruta', 'Completado', 'Cancelado'
    ];

    /**
     * ============================================================================
     * RELACIONES
     * ============================================================================
     */

    /**
     * La salida pertenece a una ruta interprovincial.
     */
    public function ruta()
    {
        return $this->belongsTo(Ruta::class, 'ruta_id');
    }

    /**
     * La salida tiene asignado un vehículo de la flota.
     */
    public function bus()
    {
        return $this->belongsTo(Bus::class, 'bus_id');
    }

    /**
     * Una salida registra múltiples compras o transacciones de venta.
     */
    public function ventas()
    {
        return $this->hasMany(Venta::class, 'salida_id');
    }

    /**
     * Una salida tiene asociados los boletos individuales vendidos (asientos 1 al 32).
     */
    public function boletos()
    {
        return $this->hasMany(Boleto::class, 'salida_id');
    }
}
