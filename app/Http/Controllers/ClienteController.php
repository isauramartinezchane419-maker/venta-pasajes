<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;

/**
 * ============================================================================
 * CONTROLADOR: ClienteController (Gestión de Clientes y Pasajeros)
 * ============================================================================
 * Administra el padrón de pasajeros y clientes compradores.
 * Incluye un endpoint AJAX clave (`buscarPorDocumento`) que permite el autocompletado
 * inmediato del nombre del pasajero al digitar su DNI en el módulo de ventas.
 */
class ClienteController extends Controller
{
    /**
     * Listado general de clientes registrados (admin/clientes/index.blade.php).
     */
    public function index()
    {
        $clientes = Cliente::latest()->get();
        return view("admin.clientes.index", compact("clientes"));
    }

    /**
     * Formulario de registro de nuevo cliente (admin/clientes/create.blade.php).
     */
    public function create()
    {
        return view("admin.clientes.create");
    }

    /**
     * Guardar nuevo cliente con validación de documento de identidad único.
     */
    public function store(Request $request)
    {
        // [GUÍA VALIDACIÓN]: Documento requerido y sin duplicados en la BD
        $request->validate([
            "tipo_documento" => "required|string",
            "documento" => "required|string|unique:clientes,documento",
            "nombres" => "required|string",
        ], [
            "documento.unique" => "Este número de documento ya está registrado para otro cliente."
        ]);

        Cliente::create([
            "tipo_documento" => $request->tipo_documento,
            "documento" => $request->documento,
            "nombres" => $request->nombres,
            "apellidos" => $request->apellidos,
            "celular" => $request->celular,
            "email" => $request->email,
            "direccion" => $request->direccion,
            "estado" => $request->estado ?? "Activo"
        ]);

        return redirect()->route("admin.clientes.index")->with("success", "Cliente registrado con éxito en la base de datos.");
    }

    /**
     * Ver ficha detallada del cliente (admin/clientes/show.blade.php).
     */
    public function show($id)
    {
        $cliente = Cliente::findOrFail($id);
        return view("admin.clientes.show", compact("cliente"));
    }

    /**
     * Formulario de edición de cliente (admin/clientes/edit.blade.php).
     */
    public function edit($id)
    {
        $cliente = Cliente::findOrFail($id);
        return view("admin.clientes.edit", compact("cliente"));
    }

    /**
     * Actualizar datos del cliente permitiendo mantener su mismo documento.
     */
    public function update(Request $request, $id)
    {
        $cliente = Cliente::findOrFail($id);

        $request->validate([
            "tipo_documento" => "required|string",
            "documento" => "required|string|unique:clientes,documento," . $id,
            "nombres" => "required|string",
        ]);

        $cliente->update([
            "tipo_documento" => $request->tipo_documento,
            "documento" => $request->documento,
            "nombres" => $request->nombres,
            "apellidos" => $request->apellidos,
            "celular" => $request->celular,
            "email" => $request->email,
            "direccion" => $request->direccion,
            "estado" => $request->estado ?? "Activo"
        ]);

        return redirect()->route("admin.clientes.index")->with("success", "Cliente actualizado correctamente.");
    }

    /**
     * Eliminar registro de cliente.
     */
    public function destroy($id)
    {
        Cliente::destroy($id);
        return redirect()->route("admin.clientes.index")->with("success", "Cliente eliminado correctamente de la base de datos.");
    }

    /**
     * ============================================================================
     * [GUÍA AJAX]: Buscar Cliente por DNI/RUC para Venta Rápida de Pasajes
     * ============================================================================
     * Invocado desde el script de 'admin.ventas' al presionar Enter o salir del input DNI:
     * - Si existe en la BD: Devuelve {status: 'success', cliente: {...}} para autorrellenar nombres.
     * - Si no existe: Permite al cajero escribir el nombre para crear la venta.
     */
    public function buscarPorDocumento(Request $request)
    {
        $doc = $request->get('documento');
        $cliente = Cliente::where('documento', $doc)->first();

        if ($cliente) {
            return response()->json([
                'status' => 'success',
                'cliente' => $cliente
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Cliente no encontrado'
        ], 404);
    }
}
