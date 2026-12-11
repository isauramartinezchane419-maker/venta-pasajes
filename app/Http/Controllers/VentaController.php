<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Salida;
use App\Models\Venta;
use App\Models\Boleto;
use App\Models\Cliente;
use App\Models\Bus;
use Barryvdh\DomPDF\Facade\Pdf;

class VentaController extends Controller
{
    /**
     * Vista principal de Venta de Pasajes conectada a la Base de Datos.
     */
    public function index(Request $request)
    {
        // 1. Obtener todas las salidas (priorizando programadas/activas para venta inmediata)
        $salidas = Salida::with(['ruta', 'bus'])
            ->orderByRaw("CASE WHEN estado = 'Programado' THEN 0 ELSE 1 END")
            ->orderBy('id', 'desc')
            ->get();

        // 2. Determinar la salida seleccionada
        $salidaId = $request->get('salida_id');
        $salidaSeleccionada = null;

        if ($salidaId) {
            $salidaSeleccionada = $salidas->firstWhere('id', $salidaId);
        }

        if (!$salidaSeleccionada && $salidas->isNotEmpty()) {
            $salidaSeleccionada = $salidas->firstWhere('estado', 'Programado') ?? $salidas->first();
        }

        // 3. Generar la distribución de asientos dinámica para la salida seleccionada
        $filas = [
            "fila_1" => [],
            "fila_2" => [],
            "fila_3" => [],
            "fila_4" => []
        ];
        $asientosOcupados = [];

        if ($salidaSeleccionada) {
            // Asientos ocupados en esta salida específica
            $asientosOcupados = Boleto::where('salida_id', $salidaSeleccionada->id)
                ->where('estado', '!=', 'Anulado')
                ->pluck('asiento')
                ->map(fn($a) => (string)$a)
                ->toArray();

            // Capacidad fija del bus: exactamente 32 asientos (4 filas de 8 asientos, distribución 2+2)
            $capacidad = 32;

            // Distribuir asientos en 4 filas (patrón 2 + 2 con pasillo)
            $precioAsiento = (float) $salidaSeleccionada->precio;

            for ($i = 1; $i <= $capacidad; $i++) {
                $numStr = (string)$i;
                $estado = in_array($numStr, $asientosOcupados) ? 'ocupado' : 'disponible';
                $seatData = [
                    'numero' => $numStr,
                    'estado' => $estado,
                    'precio' => $precioAsiento,
                    'tipo' => 'Regular 2+2'
                ];

                $mod = ($i - 1) % 4;
                if ($mod === 0) {
                    $filas['fila_1'][] = $seatData;
                } elseif ($mod === 1) {
                    $filas['fila_2'][] = $seatData;
                } elseif ($mod === 2) {
                    $filas['fila_3'][] = $seatData;
                } else {
                    $filas['fila_4'][] = $seatData;
                }
            }
        }

        return view("admin.ventas.index", compact("salidas", "salidaSeleccionada", "filas", "asientosOcupados"));
    }

    /**
     * Vista dedicada: Listado de Pasajes Vendidos
     */
    public function listado(Request $request)
    {
        $ventas = Venta::with(['salida.ruta', 'salida.bus', 'cliente', 'boletos'])
            ->latest()
            ->get();

        $totalRecaudado = $ventas->where('estado', '!=', 'Anulado')->sum('total');
        $totalPasajes = $ventas->where('estado', '!=', 'Anulado')->count();

        return view("admin.ventas.listado", compact("ventas", "totalRecaudado", "totalPasajes"));
    }

    /**
     * Endpoint JSON para cargar datos de la salida dinámicamente vía AJAX
     */
    public function getSalidaData($id)
    {
        $salida = Salida::with(['ruta', 'bus'])->find($id);

        if (!$salida) {
            return response()->json(['status' => false, 'message' => 'Salida no encontrada'], 404);
        }

        $asientosOcupados = Boleto::where('salida_id', $salida->id)
            ->where('estado', '!=', 'Anulado')
            ->pluck('asiento')
            ->map(fn($a) => (string)$a)
            ->toArray();

        $capacidad = 32; // Exactamente 32 asientos

        return response()->json([
            'status' => true,
            'salida' => [
                'id' => $salida->id,
                'codigo' => $salida->codigo,
                'ruta' => $salida->ruta ? ($salida->ruta->origen . ' ➔ ' . $salida->ruta->destino) : ($salida->ruta_nombre ?? 'N/A'),
                'fecha' => date('d/m/Y', strtotime($salida->fecha)),
                'hora_salida' => $salida->hora_salida,
                'bus' => $salida->bus ? ($salida->bus->unidad . ' (' . $salida->bus->placa . ') - ' . $salida->bus->marca) : ($salida->bus_nombre ?? 'N/A'),
                'precio' => (float) $salida->precio,
                'capacidad' => $capacidad,
                'asientos_ocupados' => $asientosOcupados
            ]
        ]);
    }

    /**
     * Guardar una nueva venta de pasajes
     */
    public function store(Request $request)
    {
        $request->validate([
            'salida_id' => 'required|exists:salidas,id',
            'asientos' => 'required|string',
            'dni_pasajero' => 'required|string|max:20',
            'nombre_pasajero' => 'required|string|max:150',
            'metodo_pago' => 'required|string'
        ]);

        $salida = Salida::findOrFail($request->salida_id);

        // Parsear lista de asientos elegidos (ej. "6,7")
        $asientosRaw = explode(',', $request->asientos);
        $asientosList = array_values(array_filter(array_map('trim', $asientosRaw)));

        if (empty($asientosList)) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => false, 'message' => 'Debe seleccionar al menos un asiento.'], 422);
            }
            return redirect()->back()->with('error', 'Debe seleccionar al menos un asiento.');
        }

        // Verificar que los asientos no hayan sido vendidos previamente en esta salida
        $asientosYaVendidos = Boleto::where('salida_id', $salida->id)
            ->whereIn('asiento', $asientosList)
            ->where('estado', '!=', 'Anulado')
            ->pluck('asiento')
            ->toArray();

        if (!empty($asientosYaVendidos)) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => false, 'message' => 'El asiento ' . implode(', ', $asientosYaVendidos) . ' ya fue ocupado.'], 422);
            }
            return redirect()->back()->with('error', 'El o los asientos ' . implode(', ', $asientosYaVendidos) . ' ya fueron ocupados.');
        }

        // Buscar o registrar al pasajero en el directorio de Clientes
        $tipoDoc = strlen($request->dni_pasajero) === 11 ? 'RUC' : 'DNI';
        $cliente = Cliente::firstOrCreate(
            ['documento' => $request->dni_pasajero],
            [
                'tipo_documento' => $tipoDoc,
                'nombres' => $request->nombre_pasajero,
                'apellidos' => $request->apellidos_pasajero ?? '',
                'celular' => $request->celular_pasajero ?? null,
                'estado' => 'Activo'
            ]
        );

        $precioUnitario = (float) $salida->precio;
        $totalVenta = count($asientosList) * $precioUnitario;

        // Generar código correlativo de boleto/venta (ej. PAS-00001)
        $ultimoId = Venta::max('id') ?? 0;
        $codigoVenta = 'PAS-' . str_pad($ultimoId + 1, 5, '0', STR_PAD_LEFT);

        $nuevaVenta = DB::transaction(function () use ($codigoVenta, $salida, $cliente, $request, $totalVenta, $asientosList, $precioUnitario) {
            $venta = Venta::create([
                'codigo' => $codigoVenta,
                'salida_id' => $salida->id,
                'cliente_id' => $cliente->id,
                'user_id' => auth()->id(),
                'dni_pasajero' => $request->dni_pasajero,
                'nombre_pasajero' => $request->nombre_pasajero,
                'metodo_pago' => $request->metodo_pago,
                'total' => $totalVenta,
                'estado' => 'Confirmado'
            ]);

            foreach ($asientosList as $asientoNum) {
                Boleto::create([
                    'venta_id' => $venta->id,
                    'salida_id' => $salida->id,
                    'asiento' => $asientoNum,
                    'precio' => $precioUnitario,
                    'estado' => 'Confirmado'
                ]);
            }

            return $venta;
        });

        // URL oficial del ticket térmico (80mm)
        $ticketUrl = route('admin.ventas.ticket', $nuevaVenta->id);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => true,
                'message' => "¡Boleto {$codigoVenta} emitido con éxito para {$request->nombre_pasajero} (Asiento #{$asientosList[0]})!",
                'venta_id' => $nuevaVenta->id,
                'codigo_boleto' => $codigoVenta,
                'asiento' => $asientosList[0],
                'ticket_url' => $ticketUrl,
                'pdf_url' => $ticketUrl
            ]);
        }

        return redirect()->route('admin.ventas', ['salida_id' => $salida->id])
            ->with('success', "¡Boleto {$codigoVenta} emitido con éxito para {$request->nombre_pasajero} (Asiento #{$asientosList[0]})!")
            ->with('venta_id', $nuevaVenta->id)
            ->with('codigo_boleto', $codigoVenta);
    }

    /**
     * Actualizar estado o datos de una venta
     */
    public function update(Request $request, $id)
    {
        $venta = Venta::findOrFail($id);

        $request->validate([
            'nombre_pasajero' => 'required|string|max:150',
            'estado' => 'required|string'
        ]);

        $venta->update([
            'nombre_pasajero' => $request->nombre_pasajero,
            'estado' => $request->estado
        ]);

        $venta->boletos()->update([
            'estado' => $request->estado
        ]);

        return redirect()->back()->with('success', 'Venta actualizada correctamente.');
    }

    /**
     * Anular una venta de pasaje y liberar los asientos
     */
    public function destroy($id)
    {
        $venta = Venta::findOrFail($id);
        $salidaId = $venta->salida_id;

        // Actualizamos estado a Anulado para liberar los asientos
        $venta->update(['estado' => 'Anulado']);
        $venta->boletos()->update(['estado' => 'Anulado']);

        return redirect()->back()
            ->with('success', "La venta #{$venta->codigo} ha sido anulada y sus asientos quedaron disponibles.");
    }

    /**
     * Preparación de datos para el Ticket Térmico Oficial (80mm)
     */
    private function obtenerDatosTicketVenta($venta)
    {
        // Cargar relaciones si faltan
        $venta->loadMissing(['salida.ruta', 'salida.bus', 'cliente', 'user', 'boletos']);

        $correlativoNum = preg_replace('/[^0-9]/', '', $venta->codigo) ?: $venta->id;
        $serie_correlativo = 'BV01 - ' . str_pad($correlativoNum, 7, '0', STR_PAD_LEFT);

        $salida = $venta->salida;
        $ruta_nombre = 'LIMA-HUANUCO';
        if ($salida && $salida->ruta) {
            $ruta_nombre = $salida->ruta->origen . '-' . $salida->ruta->destino;
        } elseif ($salida && $salida->ruta_nombre) {
            $ruta_nombre = str_replace([' ➔ ', ' -> '], '-', $salida->ruta_nombre);
        }

        // Formato fecha en español: ej. "jueves, 9 agosto, 2026"
        $dias = [
            'Sunday' => 'domingo', 'Monday' => 'lunes', 'Tuesday' => 'martes',
            'Wednesday' => 'miércoles', 'Thursday' => 'jueves', 'Friday' => 'viernes', 'Saturday' => 'sábado'
        ];
        $meses = [
            1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril', 5 => 'mayo', 6 => 'junio',
            7 => 'julio', 8 => 'agosto', 9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre'
        ];

        $fechaObj = $salida && $salida->fecha ? \Carbon\Carbon::parse($salida->fecha) : ($venta->created_at ?? now());
        $diaSemana = $dias[$fechaObj->format('l')] ?? strtolower($fechaObj->format('l'));
        $mes = $meses[(int)$fechaObj->format('n')] ?? $fechaObj->format('F');
        $fecha_viaje_es = $diaSemana . ', ' . $fechaObj->format('j') . ' ' . $mes . ', ' . $fechaObj->format('Y');

        $hora_viaje = $salida && $salida->hora_salida ? $salida->hora_salida : ($venta->created_at ? $venta->created_at->format('h:i A') : '10:00 PM');
        $asientos = $venta->boletos->pluck('asiento')->implode(', ') ?: '1';
        $total_asientos = $venta->boletos->count() ?: 1;
        $total_monto = (float) $venta->total;
        $precio_unitario = $total_asientos > 0 ? ($total_monto / $total_asientos) : $total_monto;

        $monto_en_letras = \App\Helpers\NumeroALetras::convertir($total_monto);
        $atendido_por = $venta->user ? $venta->user->name : (auth()->user() ? auth()->user()->name : 'MILAGROS');

        $empresa_nombre = 'TRANSPORTES AMÉRICA S.A.C.';
        $empresa_ruc = '20447104122';
        $empresa_direccion = 'AV. 28 DE JULIO NRO. 1560 LIMA - LIMA - LA VICTORIA Tel: (01) 4233623 Cel.: 999039262';
        $empresa_celular = '999039262';
        $empresa_web = 'www.transportesamerica.com.pe';

        // Logo del bus Transportes América para cabecera del ticket
        $busLogoBase64 = null;
        $ticketBusPath = public_path('assets/img/illustrations/bus-america-ticket.jpg');
        if (file_exists($ticketBusPath)) {
            $busLogoBase64 = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($ticketBusPath));
        } elseif (file_exists(public_path('assets/img/illustrations/bus-america.jpg'))) {
            $busLogoBase64 = 'data:image/jpeg;base64,' . base64_encode(file_get_contents(public_path('assets/img/illustrations/bus-america.jpg')));
        }

        // Formato QR SUNAT
        $qr_data = "{$empresa_ruc}|03|BV01|" . str_pad($correlativoNum, 7, '0', STR_PAD_LEFT) . "|0.00|" . number_format($total_monto, 2, '.', '') . "|" . ($venta->created_at ? $venta->created_at->format('Y-m-d') : date('Y-m-d')) . "|1|{$venta->dni_pasajero}|";

        return compact(
            'venta',
            'serie_correlativo',
            'ruta_nombre',
            'fecha_viaje_es',
            'hora_viaje',
            'asientos',
            'total_asientos',
            'precio_unitario',
            'total_monto',
            'monto_en_letras',
            'atendido_por',
            'empresa_nombre',
            'empresa_ruc',
            'empresa_direccion',
            'empresa_celular',
            'empresa_web',
            'busLogoBase64',
            'qr_data'
        );
    }

    /**
     * Vista de Comprobante / Ticket Térmico Oficial (80mm)
     */
    public function imprimirTicket($id, Request $request)
    {
        $venta = Venta::with(['salida.ruta', 'salida.bus', 'cliente', 'user', 'boletos'])->findOrFail($id);
        $data = $this->obtenerDatosTicketVenta($venta);

        if ($request->ajax()) {
            $ticketUrl = route('admin.ventas.ticket', $venta->id);
            return response()->json([
                'status' => true,
                'ticket_url' => $ticketUrl,
                'pdf_url' => $ticketUrl
            ]);
        }

        return view('admin.ventas.ticket', $data);
    }

    /**
     * Finalizar venta / despachar salida (incluso con capacidad parcial, ej. 10 pasajeros)
     */
    public function finalizarVenta($id, Request $request)
    {
        $salida = Salida::with(['ruta', 'bus'])->findOrFail($id);

        $asientosOcupados = Boleto::where('salida_id', $salida->id)
            ->where('estado', '!=', 'Anulado')
            ->pluck('asiento')
            ->toArray();
        $totalPasajeros = count($asientosOcupados);

        $accion = $request->input('accion', 'finalizar');

        if ($accion === 'reabrir') {
            $salida->estado = 'Programado';
            $salida->save();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => true,
                    'message' => "La salida [{$salida->codigo}] ha sido reabierta para venta de pasajes.",
                    'estado' => 'Programado'
                ]);
            }
            return redirect()->back()->with('success', "Salida [{$salida->codigo}] reabierta para venta de pasajes.");
        }

        // Marcar la salida como Finalizado (Despachado con los pasajeros actuales)
        $salida->estado = 'Finalizado';
        $salida->save();

        // Generar automáticamente la nueva salida para que todos los asientos vuelvan a estar disponibles
        $ultimoId = Salida::max('id') ?? 0;
        $nuevoCodigo = 'SAL-' . (1000 + $ultimoId + 1);

        $nuevaSalida = Salida::create([
            'codigo' => $nuevoCodigo,
            'ruta_id' => $salida->ruta_id,
            'bus_id' => $salida->bus_id,
            'ruta_nombre' => $salida->ruta_nombre,
            'bus_nombre' => $salida->bus_nombre,
            'fecha' => date('Y-m-d'),
            'hora_salida' => $salida->hora_salida,
            'hora_llegada' => $salida->hora_llegada,
            'precio' => $salida->precio,
            'chofer' => $salida->chofer,
            'estado' => 'Programado'
        ]);

        $redirectUrl = route('admin.ventas', ['salida_id' => $nuevaSalida->id]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => true,
                'message' => "¡Venta finalizada! Salida [{$salida->codigo}] despachada con {$totalPasajeros} pasajero(s). Se habilitó la nueva salida [{$nuevaSalida->codigo}] con todos los asientos libres para la nueva venta.",
                'total_pasajeros' => $totalPasajeros,
                'codigo' => $salida->codigo,
                'nueva_salida_id' => $nuevaSalida->id,
                'nueva_salida_codigo' => $nuevaSalida->codigo,
                'redirect_url' => $redirectUrl,
                'estado' => 'Finalizado'
            ]);
        }

        return redirect($redirectUrl)
            ->with('success', "¡Venta finalizada! Salida [{$salida->codigo}] despachada con {$totalPasajeros} pasajero(s). Se habilitó una nueva salida con todos los asientos libres.");
    }
}
