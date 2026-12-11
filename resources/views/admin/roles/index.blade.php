@extends('admin.template')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- Encabezado Principal con Botón de Nuevo Rol --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color: #4b465c;">Gestión de Roles y Permisos</h3>
            <p class="text-muted mb-0">Administre los perfiles de acceso y asigne permisos a los módulos del sistema.</p>
        </div>
        <div>
            <a href="{{ route('admin.roles.create') }}" class="btn btn-primary font-weight-bold shadow-sm px-3">
                <i class="fas fa-plus mr-1"></i> Nuevo Rol
            </a>
        </div>
    </div>

    {{-- Tabla de Roles --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
            <h5 class="fw-bold m-0 text-dark">
                <i class="fas fa-shield-alt text-primary mr-2"></i> Roles Registrados en el Sistema
            </h5>
            <span class="badge badge-light border text-primary font-weight-bold px-3 py-1">
                {{ $roles->count() }} Roles
            </span>
        </div>
        <div class="p-3">
            <div class="table-responsive">
                <table id="table" class="table table-hover table-sm align-middle mb-0" style="width: 100%;">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-center">#</th>
                            <th class="ps-3">Nombre del Rol</th>
                            <th class="text-center">Permisos Asignados</th>
                            <th class="text-center">Usuarios</th>
                            <th class="text-center">Tipo</th>
                            <th width="15%" class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($roles as $index => $role)
                        @php
                            $isSystemAdmin = in_array(strtolower($role->name), ['admin', 'administrador', 'superadmin']);
                            $userCount = $role->users->count();
                            $permCount = $role->permissions->count();
                        @endphp
                        <tr id="row-role-{{ $role->id }}">
                            <td class="text-center fw-bold text-muted">{{ $index + 1 }}</td>
                            <td class="ps-3">
                                <a href="javascript:void(0);" class="text-decoration-none fw-bold text-primary"
                                    data-bs-toggle="modal" data-bs-target="#modalVerRol{{ $role->id }}">
                                    {{ $role->name }}
                                </a>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-outline-info rounded-pill px-3 py-1 font-weight-bold" 
                                    data-bs-toggle="modal" data-bs-target="#modalVerRol{{ $role->id }}" title="Ver Permisos">
                                    <i class="fas fa-key mr-1"></i> {{ $permCount }} Permisos
                                </button>
                            </td>
                            <td class="text-center">
                                @if($userCount > 0)
                                    <span class="badge badge-success px-2 py-1 font-weight-bold">
                                        <i class="fas fa-users mr-1"></i> {{ $userCount }} {{ $userCount == 1 ? 'Usuario' : 'Usuarios' }}
                                    </span>
                                @else
                                    <span class="badge badge-light border text-muted px-2 py-1">0 Usuarios</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($isSystemAdmin)
                                    <span class="badge badge-dark px-2 py-1"><i class="fas fa-shield-alt mr-1"></i> Sistema</span>
                                @else
                                    <span class="badge badge-secondary px-2 py-1">Personalizado</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-actions btn-group-sm" role="group" aria-label="Acciones">
                                    {{-- BOTÓN VER PERMISOS --}}
                                    <button type="button" class="btn btn-info text-white" data-bs-toggle="modal"
                                        data-bs-target="#modalVerRol{{ $role->id }}" title="Ver Permisos">
                                        <i class="fas fa-eye"></i>
                                    </button>

                                    {{-- BOTÓN EDITAR --}}
                                    <a href="{{ route('admin.roles.edit', $role->id) }}" class="btn btn-success text-white" title="Editar Rol y Permisos">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    {{-- BOTÓN ELIMINAR --}}
                                    @if(!$isSystemAdmin)
                                        <button type="button" class="btn btn-danger text-white btn-delete-role" data-id="{{ $role->id }}" data-name="{{ $role->name }}" title="Eliminar Rol">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    @else
                                        <button type="button" class="btn btn-secondary text-white" style="opacity: 0.5; cursor: not-allowed;" title="Rol del sistema protegido" disabled>
                                            <i class="fas fa-lock"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- MODALES PARA VER PERMISOS DE CADA ROL --}}
@foreach($roles as $role)
@php
    $rolePermissionsByModule = $role->permissions->groupBy('modulo');
@endphp
<div class="modal fade" id="modalVerRol{{ $role->id }}" tabindex="-1" aria-labelledby="modalVerRolLabel{{ $role->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom bg-white py-3 px-4">
                <div class="d-flex align-items-center">
                    <div class="p-2 rounded mr-2" style="background-color: #e8e7fd; color: #7367f0;">
                        <i class="fas fa-shield-alt fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="modal-title font-weight-bold m-0 text-dark" id="modalVerRolLabel{{ $role->id }}">
                            Permisos del Rol: <span class="text-primary">{{ $role->name }}</span>
                        </h5>
                        <small class="text-muted">Detalle de privilegios concedidos en cada módulo</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <div>
                        <span class="text-muted font-weight-bold">Permisos Asignados:</span>
                        <span class="badge badge-primary font-weight-bold ml-1 px-3 py-1">{{ $role->permissions->count() }} de {{ \Spatie\Permission\Models\Permission::count() }} Permisos</span>
                    </div>
                    <div>
                        <span class="text-muted font-weight-bold">Usuarios con este Rol:</span>
                        <span class="badge badge-success font-weight-bold ml-1 px-3 py-1">{{ $role->users->count() }} {{ $role->users->count() == 1 ? 'Usuario' : 'Usuarios' }}</span>
                    </div>
                </div>

                @if($role->permissions->count() > 0)
                    <div style="max-height: 420px; overflow-y: auto; padding-right: 5px;">
                        @foreach($rolePermissionsByModule as $modulo => $perms)
                            <div class="mb-3">
                                <h6 class="font-weight-bold text-dark text-uppercase small mb-2 d-flex align-items-center">
                                    <span class="badge badge-light border text-dark mr-2 px-2 py-1">
                                        <i class="fas fa-folder text-warning mr-1"></i> {{ $modulo ?: 'General' }}
                                    </span>
                                    <span class="text-muted small">({{ $perms->count() }} permisos)</span>
                                </h6>
                                <div class="row g-2">
                                    @foreach($perms as $p)
                                        <div class="col-md-6 mb-2">
                                            <div class="p-2 border rounded d-flex align-items-center bg-white shadow-sm">
                                                <i class="fas fa-check-circle text-success mr-2 fa-lg"></i>
                                                <div>
                                                    <span class="small font-weight-bold text-dark d-block">{{ $p->descripcion ?? $p->name }}</span>
                                                    <small class="text-muted font-monospace" style="font-size: 11px;">{{ $p->name }}</small>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-exclamation-circle fa-2x mb-2 text-warning d-block"></i>
                        Este rol aún no tiene permisos asignados.
                    </div>
                @endif
            </div>
            <div class="modal-footer border-top bg-light py-2 px-4 d-flex justify-content-between">
                <button type="button" class="btn btn-secondary font-weight-bold px-4" data-bs-dismiss="modal">Cerrar</button>
                <a href="{{ route('admin.roles.edit', $role->id) }}" class="btn btn-primary font-weight-bold px-4">
                    <i class="fas fa-edit mr-1"></i> Modificar Permisos
                </a>
            </div>
        </div>
    </div>
</div>
@endforeach

@endsection

@section('scripts')
<script>
/**
 * ============================================================================
 * [GUÍA DE SCRIPTS]: GESTIÓN DE ROLES Y PERMISOS
 * ============================================================================
 * 1. DataTables: Inicializa la tabla con paginación, búsqueda y traducción.
 * 2. SweetAlert2: Diálogo de advertencia antes de eliminar roles y notificación
 *    de errores si un rol tiene usuarios asignados o es el rol protegido 'ADMIN'.
 */
$(document).ready(function() {
    /**
     * ------------------------------------------------------------------------
     * 1. INICIALIZACIÓN DE DATATABLES
     * ------------------------------------------------------------------------
     */
    if ($('#table').length) {
        $('#table').DataTable({
            paging      : true,
            searching   : true,
            destroy     : true,
            responsive  : true,
            ordering    : false,
            autoWidth   : false,
            lengthMenu  : [[10, 25, 50, -1], [10, 25, 50, "Todos"]],
            language: {
                "decimal": "",
                "emptyTable": "No hay información",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ Registros",
                "infoEmpty": "Mostrando 0 a 0 de 0 Registros",
                "infoFiltered": "(Filtrado de _MAX_ total Registros)",
                "infoPostFix": "",
                "thousands": ",",
                "lengthMenu": "Mostrar _MENU_ Registros",
                "loadingRecords": "Cargando...",
                "processing": "Procesando...",
                "search": "Buscar:",
                "searchPlaceholder": "Buscar rol...",
                "zeroRecords": "Sin resultados encontrados",
                "paginate": {
                    "first": "Primero",
                    "last": "Ultimo",
                    "next": "Siguiente",
                    "previous": "Anterior"
                }
            },
            columnDefs: [
                { orderable: false, targets: 5 } // Deshabilitar orden en columna de acciones
            ]
        });
    }

    /**
     * ------------------------------------------------------------------------
     * 2. [ALERTA SWEETALERT2: CONFIRMACIÓN Y ELIMINACIÓN DE ROL]
     * ------------------------------------------------------------------------
     * Solicita confirmación antes de enviar petición DELETE a RoleController@destroy.
     */
    $(document).on('click', '.btn-delete-role', function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        const name = $(this).data('name');

        // [ALERTA: DIÁLOGO DE ADVERTENCIA]
        Swal.fire({
            title: '¿Eliminar Rol?',
            text: `¿Está seguro de eliminar el rol "${name}"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-trash-alt mr-1"></i> Sí, eliminar',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d'
        }).then(function(result) {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/roles/${id}`,
                    method: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        _method: 'DELETE'
                    },
                    success: function(res) {
                        // [ALERTA: ÉXITO AL ELIMINAR ROL]
                        if (res.status) {
                            Swal.fire({
                                icon: 'success',
                                title: '¡Eliminado!',
                                text: res.message,
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        }
                    },
                    error: function(xhr) {
                        let msg = 'Error al eliminar el rol.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        }
                        // [ALERTA: ACCIÓN BLOQUEADA (Ej: Rol protegido o con usuarios asignados)]
                        Swal.fire({
                            icon: 'error',
                            title: 'Acción no permitida',
                            text: msg,
                            confirmButtonColor: '#7367f0'
                        });
                    }
                });
            }
        });
    });
});
</script>
@endsection
