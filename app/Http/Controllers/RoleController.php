<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * ============================================================================
 * CONTROLADOR: RoleController (Gestión de Roles y Permisos)
 * ============================================================================
 * Maneja el CRUD completo de Roles utilizando el paquete Spatie Permission.
 * 
 * Flujo de Funcionamiento:
 * 1. Cada Rol (ej. 'ADMIN', 'CAJERO') agrupa un conjunto de permisos específicos.
 * 2. Los permisos controlan el acceso a módulos mediante @can(...) en Blade.
 * 3. $role->syncPermissions(...) sincroniza los permisos seleccionados en la BD.
 * 4. app()[PermissionRegistrar::class]->forgetCachedPermissions() borra la caché
 *    de permisos para que los cambios surtan efecto en tiempo real sin reiniciar.
 */
class RoleController extends Controller
{
    /**
     * ============================================================================
     * MÉTODO: index() -> Listado de Roles
     * ============================================================================
     * Carga la vista principal (admin/roles/index.blade.php).
     * Incluye las relaciones 'permissions' y 'users' para optimizar consultas (Eager Loading).
     */
    public function index()
    {
        $roles = Role::with(['permissions', 'users'])->orderBy('id', 'ASC')->get();
        return view('admin.roles.index', compact('roles'));
    }

    /**
     * ============================================================================
     * MÉTODO: create() -> Formulario de Registro de Rol
     * ============================================================================
     * Obtiene el catálogo completo de permisos de la base de datos y los envía
     * a la vista 'admin.roles.create' para mostrarlos en el checklist vertical.
     */
    public function create()
    {
        $permissions = Permission::orderBy('id', 'ASC')->get();
        return view('admin.roles.create', compact('permissions'));
    }

    /**
     * ============================================================================
     * MÉTODO: store(Request $request) -> Guardar Nuevo Rol
     * ============================================================================
     * 1. Valida que el nombre sea obligatorio y único.
     * 2. Crea el registro en la tabla `roles` con guard 'web'.
     * 3. Sincroniza los permisos marcados en los checkboxes con $role->syncPermissions().
     * 4. Invalida la caché de Spatie para reflejo inmediato.
     * 5. Retorna JSON para peticiones AJAX (SweetAlert2) o redirección estándar.
     */
    public function store(Request $request)
    {
        // [GUÍA VALIDACIÓN]
        $request->validate([
            'name' => 'required|string|max:50|unique:roles,name',
            'permissions' => 'nullable|array'
        ], [
            'name.required' => 'La descripción del rol es obligatoria.',
            'name.unique' => 'Ya existe un rol registrado con este nombre.'
        ]);

        // Crear el rol en mayúsculas
        $role = Role::create([
            'name' => mb_strtoupper(trim($request->name)),
            'guard_name' => 'web'
        ]);

        // [GUÍA ROLES] Asignar permisos seleccionados mediante syncPermissions
        if ($request->has('permissions') && is_array($request->permissions)) {
            $permissions = Permission::whereIn('id', $request->permissions)->get();
            $role->syncPermissions($permissions);
        }

        // [GUÍA CACHÉ] Limpiar la memoria intermedia de permisos de Spatie
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // [GUÍA ALERTAS AJAX] Si viene por AJAX (Fetch/jQuery), responder en JSON para SweetAlert
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => true,
                'msg' => 'Rol registrado correctamente',
                'type' => 'success'
            ]);
        }

        return redirect()->route('admin.roles.index')->with('success', "Rol {$role->name} registrado exitosamente.");
    }

    /**
     * ============================================================================
     * MÉTODO: edit($id) -> Formulario de Edición de Rol
     * ============================================================================
     * Carga el rol, la lista completa de permisos y los IDs de permisos que el rol
     * tiene activos actualmente ($rolePermissions) para marcar los checkboxes correspondientes.
     */
    public function edit($id)
    {
        $role = Role::with('permissions')->findOrFail($id);
        $permissions = Permission::orderBy('id', 'ASC')->get();
        $rolePermissions = $role->permissions->pluck('id')->toArray();

        return view('admin.roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    /**
     * ============================================================================
     * MÉTODO: update(Request $request, $id) -> Actualizar Rol y Permisos
     * ============================================================================
     * 1. Protege el nombre del rol 'ADMIN' para que no sea renombrado por accidente.
     * 2. Actualiza los permisos asociados usando syncPermissions().
     * 3. Limpia la caché de Spatie.
     * 4. Retorna respuesta JSON (para SweetAlert2) o redirección HTTP.
     */
    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:50|unique:roles,name,' . $id,
            'permissions' => 'nullable|array'
        ], [
            'name.required' => 'La descripción del rol es obligatoria.',
            'name.unique' => 'Ya existe otro rol registrado con este nombre.'
        ]);

        // Protección: los roles maestros del sistema conservan su identificador
        $isSystemAdmin = in_array(strtolower($role->name), ['admin', 'administrador', 'superadmin']);
        if (!$isSystemAdmin) {
            $role->name = mb_strtoupper(trim($request->name));
            $role->save();
        }

        // [GUÍA ROLES] Sincronizar permisos actualizados
        if ($request->has('permissions') && is_array($request->permissions)) {
            $permissions = Permission::whereIn('id', $request->permissions)->get();
            $role->syncPermissions($permissions);
        } else {
            // Si no se marcó ningún checkbox, vaciar permisos
            $role->syncPermissions([]);
        }

        // Limpiar la caché de permisos
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Respuesta para AJAX / SweetAlert2
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => true,
                'msg' => 'Rol actualizado correctamente',
                'type' => 'success'
            ]);
        }

        return redirect()->route('admin.roles.index')->with('success', "Rol {$role->name} actualizado exitosamente.");
    }

    /**
     * ============================================================================
     * MÉTODO: destroy($id) -> Eliminar Rol
     * ============================================================================
     * Reglas de integridad:
     * - No permite eliminar el rol maestro 'ADMIN'.
     * - No permite eliminar un rol si tiene usuarios activos asignados.
     */
    public function destroy($id)
    {
        $role = Role::findOrFail($id);

        // [GUÍA SEGURIDAD] Prohibir eliminación del Super-Admin
        if (in_array(strtolower($role->name), ['admin', 'administrador', 'superadmin'])) {
            $msg = 'El rol de sistema no se puede eliminar por seguridad.';
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'status' => false,
                    'message' => $msg
                ], 422);
            }
            return redirect()->route('admin.roles.index')->with('error', $msg);
        }

        // [GUÍA INTEGRIDAD] Comprobar si hay usuarios usando este rol
        if ($role->users()->count() > 0) {
            $msg = "No se puede eliminar el rol {$role->name} porque tiene {$role->users()->count()} usuario(s) asignado(s).";
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'status' => false,
                    'message' => $msg
                ], 422);
            }
            return redirect()->route('admin.roles.index')->with('error', $msg);
        }

        $nombre = $role->name;
        $role->delete();

        // Limpiar caché de permisos
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'status' => true,
                'message' => "Rol {$nombre} eliminado con éxito."
            ]);
        }

        return redirect()->route('admin.roles.index')->with('success', "Rol {$nombre} eliminado con éxito.");
    }

    /**
     * ============================================================================
     * MÉTODOS DE SOPORTE PARA AJAX Y RUTAS ALTERNATIVAS
     * ============================================================================
     */

    /**
     * Obtener detalle de un rol (utilizado para el modal 'Ver Permisos')
     */
    public function detail($id = null)
    {
        $roleId = $id ?? request('id');
        $role = Role::with('permissions', 'users')->find($roleId);

        if (!$role) {
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json(['status' => false, 'message' => 'Rol no encontrado'], 404);
            }
            return redirect()->route('admin.roles.index')->with('error', 'Rol no encontrado.');
        }

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'status' => true,
                'role' => $role,
                'permissions' => $role->permissions,
                'users' => $role->users
            ]);
        }

        return redirect()->route('admin.roles.edit', $role->id);
    }

    /**
     * Obtener listado de roles en JSON para DataTables o selectores dinámicos
     */
    public function get()
    {
        $roles = Role::with(['permissions', 'users'])->orderBy('id', 'ASC')->get();
        return response()->json(['data' => $roles]);
    }

    /**
     * Alias para guardar rol desde modal AJAX
     */
    public function save(Request $request)
    {
        return $this->store($request);
    }

    /**
     * Alias para eliminar rol desde modal AJAX
     */
    public function delete(Request $request)
    {
        $id = $request->input('id');
        return $this->destroy($id);
    }
}
