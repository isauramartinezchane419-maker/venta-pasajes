<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venta;
use App\Models\Salida;
use App\Models\Ruta;
use App\Models\Bus;
use App\Models\User;
use App\Models\Boleto;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * ============================================================================
 * CONTROLADOR: ReporteController (Analítica, Reportes Financieros y Exportación)
 * ============================================================================
 * Procesa la información contable y operativa del sistema:
 * - Filtros combinados: Rango de fechas, Rutas, Buses, Cajeros, Métodos de Pago y Estados.
 * - KPIs Financieros: Recaudación neta, boletos emitidos, ticket promedio, anulaciones.
 * - Gráficos ApexCharts: Ventas por destino y distribución por método de pago.
 * - Exportación de reportes ejecutivos en PDF (DomPDF A4 Horizontal) y Excel (CSV UTF-8).
 */
class ReporteController extends Controller
{
    /**
     * ============================================================================
     * MÉTODO: ventas(Request $request) -> Tablero de Control y Reporte Financiero
     * ============================================================================
     */
    public function ventas(Request $request)
    {
        // 1. Rango de fechas por defecto: inicio de mes hasta hoy (si no se proporciona)
        $fechaInicio = $request->get('fecha_inicio', Carbon::now()->startOfMonth()->toDateString());
        $fechaFin = $request->get('fecha_fin', Carbon::now()->toDateString());

        // 2. Construcción de consulta filtrada
        $query = Venta::with(['salida.ruta', 'salida.bus', 'cliente', 'user', 'boletos']);

        if ($request->filled('fecha_inicio')) {
            $query->whereDate('created_at', '>=', $request->fecha_inicio);
        }
        if ($request->filled('fecha_fin')) {
            $query->whereDate('created_at', '<=', $request->fecha_fin);
        }
        if ($request->filled('ruta_id')) {
            $query->whereHas('salida', function ($q) use ($request) {
                $q->where('ruta_id', $request->ruta_id);
            });
        }
        if ($request->filled('bus_id')) {
            $query->whereHas('salida', function ($q) use ($request) {
                $q->where('bus_id', $request->bus_id);
            });
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->filled('metodo_pago')) {
            $query->where('metodo_pago', $request->metodo_pago);
        }
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $ventas = $query->orderBy('created_at', 'desc')->get();

        // 3. Cálculos de KPIs / Resumen Estadístico
        $ventasValidas = $ventas->where('estado', '!=', 'Anulado');
        $totalRecaudado = (float) $ventasValidas->sum('total');
        $totalPasajes = (int) $ventasValidas->sum(function ($v) {
            return $v->boletos->count();
        });
        $totalTransacciones = (int) $ventasValidas->count();
        $ticketPromedio = $totalPasajes > 0 ? ($totalRecaudado / $totalPasajes) : 0;

        $ventasAnuladas = $ventas->where('estado', 'Anulado');
        $totalAnuladas = (int) $ventasAnuladas->count();
        $montoAnulado = (float) $ventasAnuladas->sum('total');

        // 4. Datos para Gráfico 1: Evolución de Ventas por Día (ApexCharts)
        $ventasPorDia = $ventasValidas
            ->sortBy('created_at')
            ->groupBy(function ($v) {
                return Carbon::parse($v->created_at)->format('d/m/Y');
            })
            ->map(function ($dayGroup) {
                return (float) $dayGroup->sum('total');
            });

        $chartFechas = $ventasPorDia->keys()->toArray();
        $chartMontos = $ventasPorDia->values()->toArray();

        // 5. Datos para Gráfico 2: Ventas por Método de Pago (Donut)
        $ventasPorMetodo = $ventasValidas
            ->groupBy('metodo_pago')
            ->map(function ($metGroup) {
                return (float) $metGroup->sum('total');
            });

        $chartMetodosLabels = $ventasPorMetodo->keys()->toArray();
        $chartMetodosSeries = $ventasPorMetodo->values()->toArray();

        // 6. Datos para Gráfico 3: Recaudación por Ruta
        $ventasPorRuta = $ventasValidas
            ->groupBy(function ($v) {
                if ($v->salida && $v->salida->ruta) {
                    return $v->salida->ruta->origen . ' - ' . $v->salida->ruta->destino;
                }
                return $v->salida->ruta_nombre ?? 'Ruta General';
            })
            ->map(function ($rGroup) {
                return (float) $rGroup->sum('total');
            });

        $chartRutasLabels = $ventasPorRuta->keys()->toArray();
        $chartRutasSeries = $ventasPorRuta->values()->toArray();

        // 7. Catálogos para los Filtros
        $rutas = Ruta::orderBy('origen')->get();
        $buses = Bus::orderBy('unidad')->get();
        $usuarios = User::orderBy('name')->get();
        $metodosPago = ['Efectivo', 'Yape', 'Plin', 'Tarjeta de Débito', 'Tarjeta de Crédito', 'Transferencia'];
        $estados = ['Confirmado', 'Reservado', 'Anulado'];

        return view('admin.reportes.ventas', compact(
            'ventas',
            'fechaInicio',
            'fechaFin',
            'totalRecaudado',
            'totalPasajes',
            'totalTransacciones',
            'ticketPromedio',
            'totalAnuladas',
            'montoAnulado',
            'chartFechas',
            'chartMontos',
            'chartMetodosLabels',
            'chartMetodosSeries',
            'chartRutasLabels',
            'chartRutasSeries',
            'rutas',
            'buses',
            'usuarios',
            'metodosPago',
            'estados'
        ));
    }

    /**
     * Exportar Reporte de Ventas Filtradas en PDF Oficial
     */
    public function exportarPdf(Request $request)
    {
        $fechaInicio = $request->get('fecha_inicio');
        $fechaFin = $request->get('fecha_fin');

        $query = Venta::with(['salida.ruta', 'salida.bus', 'cliente', 'user', 'boletos']);

        if ($request->filled('fecha_inicio')) {
            $query->whereDate('created_at', '>=', $request->fecha_inicio);
        }
        if ($request->filled('fecha_fin')) {
            $query->whereDate('created_at', '<=', $request->fecha_fin);
        }
        if ($request->filled('ruta_id')) {
            $query->whereHas('salida', function ($q) use ($request) {
                $q->where('ruta_id', $request->ruta_id);
            });
        }
        if ($request->filled('bus_id')) {
            $query->whereHas('salida', function ($q) use ($request) {
                $q->where('bus_id', $request->bus_id);
            });
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->filled('metodo_pago')) {
            $query->where('metodo_pago', $request->metodo_pago);
        }
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $ventas = $query->orderBy('created_at', 'desc')->get();

        $ventasValidas = $ventas->where('estado', '!=', 'Anulado');
        $totalRecaudado = (float) $ventasValidas->sum('total');
        $totalPasajes = (int) $ventasValidas->sum(function ($v) {
            return $v->boletos->count();
        });
        $totalTransacciones = (int) $ventasValidas->count();
        $ventasAnuladas = $ventas->where('estado', 'Anulado');
        $totalAnuladas = (int) $ventasAnuladas->count();
        $montoAnulado = (float) $ventasAnuladas->sum('total');

        // Resumen por método de pago
        $metodosResumen = $ventasValidas->groupBy('metodo_pago')->map(function ($items) {
            return [
                'cantidad' => $items->count(),
                'total' => $items->sum('total')
            ];
        });

        $empresa = [
            'nombre' => 'TRANSPORTES AMÉRICA S.A.C.',
            'ruc' => '20447104122',
            'direccion' => 'AV. 28 DE JULIO NRO. 1560 LIMA - LIMA - LA VICTORIA',
            'telefono' => '(01) 4233623 / 999039262',
            'web' => 'www.transportesamerica.com.pe'
        ];

        $generadoPor = auth()->user()?->name ?? 'Administrador';
        $fechaGeneracion = Carbon::now()->format('d/m/Y h:i A');

        $data = compact(
            'ventas',
            'fechaInicio',
            'fechaFin',
            'totalRecaudado',
            'totalPasajes',
            'totalTransacciones',
            'totalAnuladas',
            'montoAnulado',
            'metodosResumen',
            'empresa',
            'generadoPor',
            'fechaGeneracion'
        );

        $pdf = Pdf::loadView('admin.reportes.pdf', $data)
            ->setPaper('a4', 'landscape');

        $nombreArchivo = 'reporte_ventas_' . Carbon::now()->format('Ymd_His') . '.pdf';
        return $pdf->stream($nombreArchivo);
    }

    /**
     * Exportar Reporte de Ventas en formato Excel / CSV (UTF-8 con BOM)
     */
    public function exportarExcel(Request $request)
    {
        $query = Venta::with(['salida.ruta', 'salida.bus', 'cliente', 'user', 'boletos']);

        if ($request->filled('fecha_inicio')) {
            $query->whereDate('created_at', '>=', $request->fecha_inicio);
        }
        if ($request->filled('fecha_fin')) {
            $query->whereDate('created_at', '<=', $request->fecha_fin);
        }
        if ($request->filled('ruta_id')) {
            $query->whereHas('salida', function ($q) use ($request) {
                $q->where('ruta_id', $request->ruta_id);
            });
        }
        if ($request->filled('bus_id')) {
            $query->whereHas('salida', function ($q) use ($request) {
                $q->where('bus_id', $request->bus_id);
            });
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->filled('metodo_pago')) {
            $query->where('metodo_pago', $request->metodo_pago);
        }
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $ventas = $query->orderBy('created_at', 'desc')->get();

        $nombreArchivo = 'reporte_ventas_' . Carbon::now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $nombreArchivo . '"',
        ];

        $callback = function () use ($ventas) {
            $file = fopen('php://output', 'w');

            // UTF-8 BOM para que Excel en español reconozca caracteres y tildes automáticamente
            fputs($file, "\xEF\xBB\xBF");

            // Encabezados
            fputcsv($file, [
                'N° Venta',
                'Fecha Emisión',
                'Hora',
                'DNI Pasajero',
                'Nombre Pasajero',
                'Ruta (Origen - Destino)',
                'Fecha Salida',
                'Hora Salida',
                'Bus / Unidad',
                'Placa Bus',
                'Asiento(s)',
                'Cant. Pasajes',
                'Método de Pago',
                'Vendedor / Usuario',
                'Monto Total (S/)',
                'Estado'
            ]);

            foreach ($ventas as $v) {
                $rutaNombre = 'N/A';
                if ($v->salida && $v->salida->ruta) {
                    $rutaNombre = $v->salida->ruta->origen . ' - ' . $v->salida->ruta->destino;
                } elseif ($v->salida && $v->salida->ruta_nombre) {
                    $rutaNombre = $v->salida->ruta_nombre;
                }

                $asientosStr = $v->boletos->pluck('asiento')->implode(', ');
                $cantBoletos = $v->boletos->count();

                fputcsv($file, [
                    $v->codigo,
                    Carbon::parse($v->created_at)->format('d/m/Y'),
                    Carbon::parse($v->created_at)->format('H:i:s'),
                    $v->dni_pasajero,
                    $v->nombre_pasajero,
                    $rutaNombre,
                    $v->salida && $v->salida->fecha ? Carbon::parse($v->salida->fecha)->format('d/m/Y') : 'N/A',
                    $v->salida && $v->salida->hora_salida ? $v->salida->hora_salida : 'N/A',
                    $v->salida && $v->salida->bus ? $v->salida->bus->unidad : ($v->salida->bus_nombre ?? 'N/A'),
                    $v->salida && $v->salida->bus ? $v->salida->bus->placa : 'N/A',
                    $asientosStr ?: '1',
                    $cantBoletos ?: 1,
                    $v->metodo_pago,
                    $v->user ? $v->user->name : 'Administrador',
                    number_format($v->total, 2, '.', ''),
                    $v->estado
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}

