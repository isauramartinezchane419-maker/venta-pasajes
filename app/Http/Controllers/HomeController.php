<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venta;
use App\Models\Boleto;
use App\Models\Ruta;
use App\Models\Bus;
use App\Models\Salida;

/**
 * ============================================================================
 * CONTROLADOR: HomeController (Dashboard Principal del Sistema)
 * ============================================================================
 * Calcula y suministra los KPIs ejecutivos en tiempo real:
 * - Total de ventas recaudadas en el día (en Soles).
 * - Cantidad total de pasajes emitidos no anulados.
 * - Conteo de rutas activas y buses operativos en la flota.
 * - Tabla de las 5 transacciones de ventas más recientes para reimpresión rápida.
 */
class HomeController extends Controller
{
    /**
     * Renderiza el panel principal 'admin.home'.
     */
    public function index()
    {
        // 1. Total recaudado en el día de hoy (excluyendo ventas anuladas)
        $ventasHoyTotal = Venta::whereDate('created_at', today())
            ->where('estado', '!=', 'Anulado')
            ->sum('total');

        // 2. Total histórico de boletos vendidos válidos
        $pasajesVendidos = Boleto::whereHas('venta', function ($q) {
            $q->where('estado', '!=', 'Anulado');
        })->count();

        // 3. Indicadores de infraestructura (rutas y buses)
        $rutasActivasCount = Ruta::where('estado', 'Activa')->count();
        $busesOperativosCount = Bus::where('estado', 'Operativo')->count();
        $totalBuses = Bus::count();

        // 4. Últimas 5 ventas con Eager Loading para rendimiento óptimo
        $ultimasVentas = Venta::with(['salida.ruta', 'salida.bus', 'boletos'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.home', compact(
            'ventasHoyTotal',
            'pasajesVendidos',
            'rutasActivasCount',
            'busesOperativosCount',
            'totalBuses',
            'ultimasVentas'
        ));
    }
}
