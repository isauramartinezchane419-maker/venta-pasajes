<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * ============================================================================
 * MODELO: Ruta (Rutas Interprovinciales)
 * ============================================================================
 * Define el trayecto de viaje interprovincial (origen y destino), la distancia
 * aproximada, la duración en horas y el precio tarifario base de partida.
 */
class Ruta extends Model
{
    use HasFactory;

    protected $table = 'rutas';

    /**
     * Campos asignables:
     */
    protected $fillable = [
        'origen',      // Ciudad o terminal de origen (ej: 'LIMA')
        'destino',     // Ciudad o terminal de destino (ej: 'HUÁNUCO')
        'duracion',    // Tiempo estimado de viaje (ej: '8 horas')
        'distancia',   // Kilómetros de recorrido (ej: '415 km')
        'precio_base', // Tarifa de referencia por asiento
        'estado'       // Estado de la ruta: 1 = Activa, 0 = Suspendida
    ];

    /**
     * ============================================================================
     * RELACIONES
     * ============================================================================
     */

    /**
     * Una ruta agrupa todas las salidas programadas que recorren dicho trayecto.
     */
    public function salidas()
    {
        return $this->hasMany(Salida::class, 'ruta_id');
    }
}
