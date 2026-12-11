<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

/**
 * ============================================================================
 * CONTROLADOR: UsuarioController (Gestión de Usuarios y Asignación de Roles)
 * ============================================================================
 * Gestiona la creación, edición, eliminación y asignación de roles a los usuarios
 * del sistema de venta de pasajes.
 * 
 * Arquitectura de Respuestas:
 * - Diseñado para responder fluidamente tanto a peticiones AJAX desde modales
 *   (devolviendo {status, msg, type} para SweetAlert2) como a formularios convencionales.
 */
class UsuarioController extends Controller
{
    /**
     * ============================================================================
     * MÉTODO: index() -> Vista Principal de Usuarios
     * ============================================================================
     * Renderiza la tabla de usuarios (admin/usuarios/index.blade.php) y suministra
     * la lista de roles para los selects de los modales.
     */
    public function index()
    {
        $roles = Role::orderBy('name')->get();
        return view('admin.usuarios.index', compact('roles'));
    }

    /**
     * ============================================================================
     * MÉTODO: get() -> Alimentador AJAX para DataTables
     * ============================================================================
     * Genera la lista de usuarios en formato JSON consumida por $('#table').DataTable().
     * Incluye badges de roles de colores y botones de acción rápida con atributos data-id.
     */
    public function get()
    {
        $users = User::with('roles')->orderBy('id', 'DESC')->get();
        $data = [];

        foreach ($users as $index => $u) {
            $id = $u->id;
            $roleBadge = 'Sin Rol';

            // [GUÍA ROLES] Identificar el rol asignado para mostrar un badge estilizado
            if ($u->roles->first()) {
                $rName = $u->roles->first()->name;
                $roleBadge = in_array(strtolower($rName), ['admin', 'administrador', 'superadmin'])
                    ? '<span class="badge badge-primary px-2 py-1 font-weight-bold">'.$rName.'</span>'
                    : '<span class="badge badge-info px-2 py-1 font-weight-bold">'.$rName.'</span>';
            } else {
                $roleBadge = '<span class="badge badge-light border text-muted px-2 py-1">Sin Rol</span>';
            }

            // [GUÍA VISTA / BOTONES] Botones con clases para delegación de eventos jQuery
            // .btn-view-roles (Modal roles), .btn-detail (Modal editar), .btn-confirm (Alerta eliminar)
            $btn = '<div class="btn-group btn-group-actions btn-group-sm" role="group" aria-label="Acciones">
                        <button type="button" class="btn btn-info text-white btn-view-roles" data-id="'.$id.'" title="Asignar Roles">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button type="button" class="btn btn-success text-white btn-detail" data-id="'.$id.'" title="Editar Usuario">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button type="button" class="btn btn-danger text-white btn-confirm" data-id="'.$id.'" title="Eliminar Usuario">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>';

            $data[] = [
                'id'       => $index + 1,
                'nombres'  => $u->name,
                'rol'      => $roleBadge,
                'acciones' => $btn
            ];
        }

        return response()->json(['data' => $data]);
    }

    /**
     * ============================================================================
     * MÉTODO: save(Request $request) -> Guardar Nuevo Usuario desde Modal AJAX
     * ============================================================================
     * 1. Valida campos obligatorios (nombres, user, password).
     * 2. Verifica que el nombre de usuario y correo sean únicos.
     * 3. Encripta la contraseña con Hash::make().
     * 4. Asigna el rol con $newUser->assignRole($role).
     * 5. Devuelve respuesta JSON consumida por toast_msg() / Swal.fire() en el frontend.
     */
    public function save(Request $request)
    {
        $nombres   = trim($request->input('nombres') ?? $request->input('name') ?? '');
        $userLogin = trim($request->input('user') ?? '');
        $password  = trim($request->input('password') ?? '');
        $role      = $request->input('role');

        // [GUÍA ALERTAS] Validación de campos vacíos -> Alerta tipo Warning
        if (empty($nombres) || empty($userLogin) || empty($password)) {
            return response()->json([
                'status' => false,
                'msg'    => 'Por favor complete todos los campos obligatorios',
                'type'   => 'warning'
            ]);
        }

        // [GUÍA SEGURIDAD] Comprobar nombre de usuario duplicado
        if (User::where('user', mb_strtolower($userLogin))->exists()) {
            return response()->json([
                'status' => false,
                'msg'    => 'El nombre de usuario ya se encuentra registrado',
                'type'   => 'warning'
            ]);
        }

        $email = str_contains($userLogin, '@') ? $userLogin : "{$userLogin}@pasajes.com";

        // Comprobar correo único
        if (User::where('email', $email)->exists()) {
            return response()->json([
                'status' => false,
                'msg'    => 'El correo electrónico generado ya se encuentra registrado por otro usuario',
                'type'   => 'warning'
            ]);
        }

        try {
            // [GUÍA MODELO] Creación del usuario con clave encriptada
            $newUser = User::create([
                'name'     => $nombres,
                'user'     => mb_strtolower($userLogin),
                'email'    => $email,
                'password' => Hash::make($password),
                'estado'   => '1'
            ]);

            // [GUÍA ROLES] Asignación directa del rol de Spatie
            if (!empty($role)) {
                $newUser->assignRole($role);
            }

            // [GUÍA ALERTAS] Éxito -> Alerta verde toast / SweetAlert2
            return response()->json([
                'status' => true,
                'msg'    => 'Usuario registrado correctamente',
                'type'   => 'success'
            ]);
        } catch (\Throwable $e) {
            // [GUÍA ALERTAS] Error de servidor -> Alerta roja SweetAlert2
            return response()->json([
                'status' => false,
                'msg'    => 'Error al crear el usuario: ' . $e->getMessage(),
                'type'   => 'error'
            ], 500);
        }
    }

    /**
     * ============================================================================
     * MÉTODO: detail(Request $request) -> Obtener Datos para Editar en Modal
     * ============================================================================
     * Devuelve en JSON los datos del usuario para poblar los inputs del modal #modal-edit.
     */
    public function detail(Request $request)
    {
        $id = $request->input('id') ?? $request->route('id');
        $user = User::with('roles')->find($id);

        if (!$user) {
            return response()->json(['status' => false, 'msg' => 'Usuario no encontrado', 'type' => 'error']);
        }

        return response()->json([
            'status' => true,
            'user'   => [
                'id'      => $user->id,
                'nombres' => $user->name,
                'user'    => $user->user,
                'email'   => $user->email,
                'role'    => $user->roles->first() ? $user->roles->first()->name : ''
            ]
        ]);
    }

    /**
     * ============================================================================
     * MÉTODO: storeModal(Request $request) -> Actualizar Usuario desde Modal
     * ============================================================================
     * Actualiza nombres, usuario, correo y sincroniza el rol ($user->syncRoles).
     * Si el campo 'password' no está vacío, encripta y actualiza la clave.
     */
    public function storeModal(Request $request)
    {
        $id = $request->input('id');
        $user = User::find($id);

        if (!$user) {
            return response()->json(['status' => false, 'msg' => 'Usuario no encontrado', 'type' => 'error']);
        }

        $nombres   = trim($request->input('nombres') ?? $request->input('name') ?? '');
        $userLogin = trim($request->input('user') ?? '');

        if (empty($nombres) || empty($userLogin)) {
            return response()->json([
                'status' => false,
                'msg'    => 'Los campos Nombres y Nombre de Usuario son obligatorios',
                'type'   => 'warning'
            ]);
        }

        // Validar unicidad del login ignorando el usuario actual
        $existing = User::where('user', mb_strtolower($userLogin))->where('id', '!=', $id)->first();
        if ($existing) {
            return response()->json([
                'status' => false,
                'msg'    => 'El nombre de usuario ya está en uso por otro registro',
                'type'   => 'warning'
            ]);
        }

        $email = str_contains($userLogin, '@') ? $userLogin : "{$userLogin}@pasajes.com";
        $existingEmail = User::where('email', $email)->where('id', '!=', $id)->first();
        if ($existingEmail) {
            return response()->json([
                'status' => false,
                'msg'    => 'El correo electrónico ya está en uso por otro registro',
                'type'   => 'warning'
            ]);
        }

        try {
            $user->name = $nombres;
            $user->user = mb_strtolower($userLogin);
            $user->email = $email;

            // Actualizar contraseña solo si el usuario escribió una nueva
            if ($request->filled('password')) {
                $user->password = Hash::make(trim($request->input('password')));
            }

            $user->save();

            // [GUÍA ROLES] Sincronizar el nuevo rol
            if ($request->filled('role')) {
                $user->syncRoles([$request->input('role')]);
            }

            return response()->json([
                'status' => true,
                'msg'    => 'Usuario actualizado correctamente',
                'type'   => 'success'
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'msg'    => 'Error al actualizar el usuario: ' . $e->getMessage(),
                'type'   => 'error'
            ], 500);
        }
    }

    /**
     * ============================================================================
     * MÉTODO: delete(Request $request) -> Eliminar Usuario (AJAX)
     * ============================================================================
     * Reglas de protección:
     * - No permite que un usuario elimine su propia sesión activa.
     * - Protege permanentemente la cuenta ID 1 / 'admin'.
     */
    public function delete(Request $request)
    {
        $id = $request->input('id');
        $user = User::find($id);

        if (!$user) {
            return response()->json(['status' => false, 'msg' => 'Usuario no encontrado', 'type' => 'error']);
        }

        // [GUÍA SEGURIDAD] Prohibir auto-eliminación
        if ((int)$user->id === (int)auth()->id()) {
            return response()->json([
                'status' => false,
                'msg'    => 'No puedes eliminar tu propia cuenta en sesión',
                'type'   => 'warning'
            ]);
        }

        // [GUÍA SEGURIDAD] Prohibir eliminar el admin principal
        if ((int)$user->id === 1 || strtolower($user->user) === 'admin') {
            return response()->json([
                'status' => false,
                'msg'    => 'El usuario Administrador principal está protegido',
                'type'   => 'warning'
            ]);
        }

        $user->delete();

        return response()->json([
            'status' => true,
            'msg'    => 'Usuario eliminado con éxito',
            'type'   => 'success'
        ]);
    }

    /**
     * ============================================================================
     * MÉTODO: viewRole(Request $request) -> Modal de Gestión de Rol
     * ============================================================================
     * Carga el rol actual del usuario para el modal rápido de asignación de rol.
     */
    public function viewRole(Request $request)
    {
        $id = $request->input('id');
        $user = User::with('roles')->find($id);

        if (!$user) {
            return response()->json(['status' => false, 'msg' => 'Usuario no encontrado', 'type' => 'error']);
        }

        $roles = Role::orderBy('name')->get();
        $userRole = $user->roles->first() ? $user->roles->first()->id : null;

        return response()->json([
            'status' => true,
            'data'   => [
                'user'     => $user,
                'roles'    => $roles,
                'userRole' => $userRole
            ]
        ]);
    }

    /**
     * ============================================================================
     * MÉTODO: updateRole(Request $request) -> Guardar Rol Asignado
     * ============================================================================
     */
    public function updateRole(Request $request)
    {
        $id = $request->input('id');
        $user = User::find($id);

        if (!$user) {
            return response()->json(['status' => false, 'msg' => 'Usuario no encontrado', 'type' => 'error']);
        }

        $roleId = $request->input('role_id') ?? $request->input('role');
        if (!$roleId) {
            return response()->json(['status' => false, 'msg' => 'Debe seleccionar un rol', 'type' => 'warning']);
        }

        $role = Role::find($roleId);
        if ($role) {
            $user->syncRoles([$role->name]);
        }

        return response()->json([
            'status' => true,
            'msg'    => 'Rol asignado correctamente',
            'type'   => 'success'
        ]);
    }

    /**
     * ============================================================================
     * MÉTODOS DE COMPATIBILIDAD CON FORMULARIOS CONVENCIONALES (create, store, edit, update, destroy)
     * ============================================================================
     */
    public function create()
    {
        $roles = Role::orderBy('name')->get();
        return view('admin.usuarios.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $res = $this->save($request);
        if ($request->ajax() || $request->wantsJson()) {
            return $res;
        }
        $data = $res->getData(true);
        if ($data['status']) {
            return redirect()->route('admin.usuarios.index')->with('success', $data['msg']);
        }
        return redirect()->back()->withInput()->with('error', $data['msg']);
    }

    public function edit($id)
    {
        $user = User::with('roles')->findOrFail($id);
        $roles = Role::orderBy('name')->get();
        return view('admin.usuarios.edit', compact('user', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $request->merge(['id' => $id]);
        $res = $this->storeModal($request);
        if ($request->ajax() || $request->wantsJson()) {
            return $res;
        }
        $data = $res->getData(true);
        if ($data['status']) {
            return redirect()->route('admin.usuarios.index')->with('success', $data['msg']);
        }
        return redirect()->back()->withInput()->with('error', $data['msg']);
    }

    public function destroy($id)
    {
        $request = new Request(['id' => $id]);
        return $this->delete($request);
    }
}
