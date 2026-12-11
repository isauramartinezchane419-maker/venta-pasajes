<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bus;
use App\Models\Ruta;
use App\Models\Salida;

/**
 * ============================================================================
 * CONTROLADOR: RutaController (Rutas, Salidas Programadas y Automóviles)
 * ============================================================================
 * Centraliza la logística de transporte de Transportes AMÉRICA dividida en 3 módulos:
 * 1. Salidas Programadas: Itinerarios de viaje en fechas y horas específicas.
 * 2. Rutas Interprovinciales: Ciudades de origen, destino, kilometraje y tarifas base.
 * 3. Automóviles: Vehículos estandarizados con capacidad oficial de 32 Asientos.
 */
class RutaController extends Controller
{
    /**
     * Redirección por defecto a la lista de Salidas Programadas.
     */
    public function index()
    {
        return $this->salidas();
    }

    /* =========================================================================
     * MÓDULO 1: SALIDAS PROGRAMADAS (resources/views/admin/salidas/)
     * ========================================================================= */

    /**
     * Listado general de salidas programadas con relaciones de ruta y bus.
     */
    public function salidas()
    {
        $salidas = Salida::latest()->get()->map(function ($s) {
            return [
                "id" => $s->id,
                "codigo" => $s->codigo,
                "ruta" => $s->ruta_nombre ?? ($s->ruta ? ($s->ruta->origen . ' -> ' . $s->ruta->destino) : 'N/A'),
                "bus" => $s->bus_nombre ?? ($s->bus ? ($s->bus->unidad . ' (' . $s->bus->placa . ')') : 'N/A'),
                "fecha" => date("d/m/Y", strtotime($s->fecha)),
                "hora_salida" => $s->hora_salida,
                "hora_llegada" => $s->hora_llegada,
                "precio" => $s->precio,
                "estado" => $s->estado
            ];
        });

        return view("admin.salidas.index", compact("salidas"));
    }

    /**
     * Formulario para programar una nueva salida (asigna Ruta y Bus disponible).
     */
    public function createSalida()
    {
        $rutas = Ruta::all()->map(function ($r) {
            return [
                "id" => $r->id,
                "origen" => $r->origen,
                "destino" => $r->destino,
                "precio_base" => $r->precio_base
            ];
        });

        $buses = Bus::all()->map(function ($b) {
            return [
                "id" => $b->id,
                "unidad" => $b->unidad,
                "placa" => $b->placa,
                "marca" => $b->marca
            ];
        });

        return view("admin.salidas.create", compact("rutas", "buses"));
    }

    /**
     * Vista de detalle de una salida programada.
     */
    public function showSalida($id)
    {
        $s = Salida::find($id);
        if (!$s) {
            return redirect()->route("admin.salidas.index")->with("error", "Salida no encontrada.");
        }

        $salida = [
            "id" => $s->id,
            "codigo" => $s->codigo,
            "ruta" => $s->ruta_nombre ?? ($s->ruta ? ($s->ruta->origen . ' -> ' . $s->ruta->destino) : 'N/A'),
            "bus" => $s->bus_nombre ?? ($s->bus ? ($s->bus->unidad . ' (' . $s->bus->placa . ')') : 'N/A'),
            "fecha" => date("d/m/Y", strtotime($s->fecha)),
            "hora_salida" => $s->hora_salida,
            "hora_llegada" => $s->hora_llegada,
            "precio" => $s->precio,
            "estado" => $s->estado
        ];

        return view("admin.salidas.show", compact("salida"));
    }

    /**
     * Formulario para reprogramar o editar horario/chofer de una salida.
     */
    public function editSalida($id)
    {
        $s = Salida::find($id);
        if (!$s) {
            return redirect()->route("admin.salidas.index")->with("error", "Salida no encontrada.");
        }

        $rutas = Ruta::all()->map(function ($r) {
            return [
                "id" => $r->id,
                "origen" => $r->origen,
                "destino" => $r->destino,
                "precio_base" => $r->precio_base
            ];
        });

        $buses = Bus::all()->map(function ($b) {
            return [
                "id" => $b->id,
                "unidad" => $b->unidad,
                "placa" => $b->placa,
                "marca" => $b->marca
            ];
        });

        $salida = [
            "id" => $s->id,
            "codigo" => $s->codigo,
            "ruta_id" => $s->ruta_id,
            "bus_id" => $s->bus_id,
            "ruta" => $s->ruta_nombre ?? ($s->ruta ? ($s->ruta->origen . ' -> ' . $s->ruta->destino) : 'N/A'),
            "bus" => $s->bus_nombre ?? ($s->bus ? ($s->bus->unidad . ' (' . $s->bus->placa . ')') : 'N/A'),
            "fecha" => $s->fecha,
            "hora_salida" => $s->hora_salida,
            "hora_llegada" => $s->hora_llegada,
            "precio" => $s->precio,
            "chofer" => $s->chofer,
            "estado" => $s->estado
        ];

        return view("admin.salidas.edit", compact("salida", "rutas", "buses"));
    }

    /**
     * Guardar nueva salida programada en la base de datos.
     */
    public function storeSalida(Request $request)
    {
        $count = Salida::count() + 1;
        $numero = 1001;

    while (\App\Models\Salida::where('codigo', "SAL-$numero")->exists()) {
    $numero++;
    }

    $codigo = "SAL-$numero";

        $ruta = $request->ruta_id ? Ruta::find($request->ruta_id) : null;
        $bus = $request->bus_id ? Bus::find($request->bus_id) : null;

        Salida::create([
            "codigo" => $codigo,
            "ruta_id" => $request->ruta_id,
            "bus_id" => $request->bus_id,
            "ruta_nombre" => $ruta ? ($ruta->origen . " ➔ " . $ruta->destino) : ($request->ruta_nombre ?? "LIMA -> HUANUCO"),
            "bus_nombre" => $bus ? ($bus->unidad . " [" . $bus->placa . "]") : ($request->bus_nombre ?? "Bus 01"),
            "fecha" => $request->fecha ?? date("Y-m-d"),
            "hora_salida" => $request->hora_salida ?? "20:00",
            "hora_llegada" => $request->hora_llegada ?? "05:00",
            "precio" => floatval($request->precio ?? 50.00),
            "chofer" => $request->chofer ?? "Conductor Asignado",
            "estado" => $request->estado ?? "Programado"
        ]);

        return redirect()->route("admin.salidas.index")->with("success", "Salida programada creada exitosamente.");
    }

    /**
     * Actualizar salida programada.
     */
    public function updateSalida(Request $request, $id)
    {
        $s = Salida::findOrFail($id);

        $ruta = $request->ruta_id ? Ruta::find($request->ruta_id) : null;
        $bus = $request->bus_id ? Bus::find($request->bus_id) : null;

        $s->update([
            "ruta_id" => $request->ruta_id ?? $s->ruta_id,
            "bus_id" => $request->bus_id ?? $s->bus_id,
            "ruta_nombre" => $ruta ? ($ruta->origen . " ➔ " . $ruta->destino) : $s->ruta_nombre,
            "bus_nombre" => $bus ? ($bus->unidad . " [" . $bus->placa . "]") : $s->bus_nombre,
            "fecha" => $request->fecha ?? $s->fecha,
            "hora_salida" => $request->hora_salida ?? $s->hora_salida,
            "hora_llegada" => $request->hora_llegada ?? $s->hora_llegada,
            "precio" => floatval($request->precio ?? $s->precio),
            "chofer" => $request->chofer ?? $s->chofer,
            "estado" => $request->estado ?? $s->estado
        ]);

        return redirect()->route("admin.salidas.index")->with("success", "Salida programada actualizada exitosamente.");
    }

    /**
     * Eliminar salida programada.
     */
    public function destroySalida($id)
    {
        Salida::destroy($id);
        return redirect()->route("admin.salidas.index")->with("success", "Salida programada eliminada exitosamente.");
    }


    /* =========================================================================
     * MÓDULO 2: RUTAS INTERPROVINCIALES (resources/views/admin/rutas/)
     * ========================================================================= */

    /**
     * Listado de rutas interprovinciales registradas.
     */
    public function rutas()
    {
        $rutas = Ruta::latest()->get()->map(function ($r) {
            return [
                "id" => $r->id,
                "origen" => $r->origen,
                "destino" => $r->destino,
                "duracion" => $r->duracion,
                "distancia" => $r->distancia,
                "precio_base" => $r->precio_base,
                "estado" => $r->estado
            ];
        });

        return view("admin.rutas.index", compact("rutas"));
    }

    public function createRuta()
    {
        return view("admin.rutas.create");
    }

    public function showRuta($id)
    {
        $r = Ruta::find($id);
        if (!$r) {
            return redirect()->route("admin.rutas.index")->with("error", "Ruta no encontrada.");
        }

        $ruta = [
            "id" => $r->id,
            "origen" => $r->origen,
            "destino" => $r->destino,
            "duracion" => $r->duracion,
            "distancia" => $r->distancia,
            "precio_base" => $r->precio_base,
            "estado" => $r->estado
        ];

        return view("admin.rutas.show", compact("ruta"));
    }

    public function editRuta($id)
    {
        $r = Ruta::find($id);
        if (!$r) {
            return redirect()->route("admin.rutas.index")->with("error", "Ruta no encontrada.");
        }

        $ruta = [
            "id" => $r->id,
            "origen" => $r->origen,
            "destino" => $r->destino,
            "duracion" => $r->duracion,
            "distancia" => $r->distancia,
            "precio_base" => $r->precio_base,
            "estado" => $r->estado
        ];

        return view("admin.rutas.edit", compact("ruta"));
    }

    public function storeRuta(Request $request)
    {
        Ruta::create([
            "origen" => strtoupper($request->origen ?? "LIMA"),
            "destino" => strtoupper($request->destino ?? "HUÁNUCO"),
            "duracion" => $request->duracion ?? "8 Horas",
            "distancia" => $request->distancia ?? "415 km",
            "precio_base" => floatval($request->precio_base ?? 50.00),
            "estado" => $request->estado ?? "Activa"
        ]);

        return redirect()->route("admin.rutas.index")->with("success", "Ruta guardada en la base de datos.");
    }

    public function updateRuta(Request $request, $id)
    {
        $r = Ruta::findOrFail($id);

        $r->update([
            "origen" => strtoupper($request->origen ?? $r->origen),
            "destino" => strtoupper($request->destino ?? $r->destino),
            "duracion" => $request->duracion ?? $r->duracion,
            "distancia" => $request->distancia ?? $r->distancia,
            "precio_base" => floatval($request->precio_base ?? $r->precio_base),
            "estado" => $request->estado ?? $r->estado
        ]);

        return redirect()->route("admin.rutas.index")->with("success", "Ruta actualizada en la base de datos.");
    }

    public function destroyRuta($id)
    {
        Ruta::destroy($id);
        return redirect()->route("admin.rutas.index")->with("success", "Ruta eliminada de la base de datos.");
    }


    /* =========================================================================
     * MÓDULO 3: AUTOMÓVILES (resources/views/admin/buses/)
     * ========================================================================= */

    /**
     * Listado de buses de la flota (estandarizado siempre a 32 Asientos).
     */
    public function buses()
    {
        // Normalizar automáticamente cualquier bus a la capacidad oficial de 32 asientos
        Bus::where('capacidad', '!=', '32 Pasajeros')->update(['capacidad' => '32 Pasajeros']);

        $buses = Bus::latest()->get()->map(function ($b) {
            return [
                "id" => $b->id,
                "unidad" => $b->unidad,
                "placa" => $b->placa,
                "marca" => $b->marca,
                "capacidad" => "32 Pasajeros",
                "piso" => $b->piso ?? "Piso Único / Regular 2+2",
                "estado" => $b->estado
            ];
        });

        return view("admin.buses.index", compact("buses"));
    }

    public function createBus()
    {
        return view("admin.buses.create");
    }

    public function showBus($id)
    {
        $b = Bus::find($id);
        if (!$b) {
            return redirect()->route("admin.buses.index")->with("error", "Bus no encontrado.");
        }

        $bus = [
            "id" => $b->id,
            "unidad" => $b->unidad,
            "placa" => $b->placa,
            "marca" => $b->marca,
            "capacidad" => "32 Asientos (Distribución 2+2)",
            "piso" => $b->piso ?? "Piso Único / Regular 2+2",
            "estado" => $b->estado
        ];

        return view("admin.buses.show", compact("bus"));
    }

    public function editBus($id)
    {
        $b = Bus::find($id);
        if (!$b) {
            return redirect()->route("admin.buses.index")->with("error", "Bus no encontrado.");
        }

        $bus = [
            "id" => $b->id,
            "unidad" => $b->unidad,
            "placa" => $b->placa,
            "marca" => $b->marca,
            "capacidad" => "32 Pasajeros",
            "piso" => $b->piso ?? "Piso Único / Regular 2+2",
            "estado" => $b->estado
        ];

        return view("admin.buses.edit", compact("bus"));
    }

    /**
     * Guardar nueva unidad de bus: asigna automáticamente 'capacidad' => '32 Pasajeros'.
     */
    public function storeBus(Request $request)
    {
        Bus::create([
            "unidad" => $request->unidad ?? ("Unidad #" . rand(100, 999)),
            "placa" => strtoupper($request->placa ?? ("PER-" . rand(100, 999))),
            "marca" => $request->marca ?? "Volvo B450R",
            "capacidad" => "32 Pasajeros",
            "piso" => "Piso Único / Regular 2+2",
            "estado" => $request->estado ?? "Operativo"
        ]);

        return redirect()->route("admin.buses.index")->with("success", "Unidad de bus guardada exitosamente.");
    }

    /**
     * Actualizar datos del bus asegurando que la capacidad se mantenga en 32 Pasajeros.
     */
    public function updateBus(Request $request, $id)
    {
        $b = Bus::findOrFail($id);

        $b->update([
            "unidad" => $request->unidad ?? $b->unidad,
            "placa" => strtoupper($request->placa ?? $b->placa),
            "marca" => $request->marca ?? $b->marca,
            "capacidad" => "32 Pasajeros",
            "estado" => $request->estado ?? $b->estado
        ]);

        return redirect()->route("admin.buses.index")->with("success", "Unidad de bus actualizada exitosamente.");
    }

    public function destroyBus($id)
    {
        Bus::destroy($id);
        return redirect()->route("admin.buses.index")->with("success", "Unidad de bus eliminada de la base de datos.");
    }
}
