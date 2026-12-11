<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * ============================================================================
 * MODELO: Bus (Automóvilde la Empresa)
 * ============================================================================
 * Gestiona los vehículos de transporte interprovincial de Transportes AMÉRICA.
 * Regla de negocio: Todos los buses cuentan con una configuración estandarizada
 * de 32 Asientos (1 solo piso, formato Regular 2+2).
 */
class Bus extends Model
{
    use HasFactory;

    // Nombre explícito de la tabla en la base de datos
    protected $table = 'buses';

    /**
     * Atributos asignables de forma masiva:
     */
    protected $fillable = [
        'unidad',
        'placa',      // Número de placa oficial MTC (ej: 'ABC-123')
        'marca',      // Marca o fabricante (ej: 'Mercedes-Benz', 'Scania', 'Volvo')
        'capacidad',  // Estandarizado en '32 Pasajeros'
        'piso',       // Estandarizado en 1 piso
        'estado'      // Estado operativo: 1 = Activo / En Servicio, 0 = Inactivo
    ];

    /**
     * ============================================================================
     * RELACIONES
     * ============================================================================
     */

    /**
     * Un bus tiene múltiples salidas programadas en el itinerario.
     */
    public function salidas()
    {
        return $this->hasMany(Salida::class, 'bus_id');
    }
}
