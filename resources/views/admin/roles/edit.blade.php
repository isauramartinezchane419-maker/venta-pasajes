@extends('admin.template')

@section('content')
<div class="container-fluid px-4 py-4">

    @php
        $isSystemAdmin = in_array(strtolower($role->name), ['admin', 'administrador', 'superadmin']);
    @endphp

    {{-- Encabezado con Botón de Regreso --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-1" style="color: #4b465c;">Actualizar</h4>
            <p class="text-muted mb-0 small">Modifique la información del rol y configure los accesos permitidos.</p>
        </div>
        <div>
            <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary btn-sm fw-semibold">
                <i class="fas fa-arrow-left me-1"></i> Volver a Roles
            </a>
        </div>
    </div>

    {{-- Formulario Principal Limpio e Idéntico a la Referencia --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            <form action="{{ route('admin.roles.update', $role->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Campo: Descripción --}}
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="name" class="form-label fw-normal text-secondary mb-0" style="font-size: 14px;">Descripción</label>
                        @if($isSystemAdmin)
                            <span class="badge bg-warning text-dark font-weight-bold" style="font-size: 11px;">
                                <i class="fas fa-lock me-1"></i> Rol del Sistema Protegido
                            </span>
                        @endif
                    </div>
                    <input type="text" 
                           id="name" 
                           class="form-control form-control-lg text-uppercase {{ $isSystemAdmin ? 'bg-light' : '' }}" 
                           name="name" 
                           value="{{ old('name', $role->name) }}" 
                           {{ $isSystemAdmin ? 'readonly' : '' }} 
                           required 
                           style="border-radius: 6px; border: 1px solid #d9dee3; font-size: 15px;" />
                    @if($isSystemAdmin)
                        <small class="text-warning d-block mt-1" style="font-size: 12px;">
                            <i class="fas fa-info-circle me-1"></i> El nombre del rol principal del sistema está protegido.
                        </small>
                    @endif
                </div>

                {{-- Campo: Listado de Roles (Permisos) --}}
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-1 border-bottom">
                        <label class="form-label fw-normal text-secondary mb-0" style="font-size: 14px;">Listado de Roles</label>
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-primary btn-sm px-2 py-0" id="btn-select-all" style="font-size: 12px;">
                                <i class="fas fa-check-double me-1"></i> Marcar Todos
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm px-2 py-0" id="btn-deselect-all" style="font-size: 12px;">
                                <i class="fas fa-times me-1"></i> Desmarcar Todos
                            </button>
                        </div>
                    </div>

                    {{-- Lista vertical limpia y espaciada idéntica a la imagen --}}
                    <div class="roles-list-container" style="max-height: 480px; overflow-y: auto; padding-right: 5px;">
                        @foreach ($permissions as $permission)
                        @php
                            $isChecked = in_array($permission->id, old('permissions', $rolePermissions));
                        @endphp
                        <div class="form-check mb-2 d-flex align-items-center">
                            <input class="form-check-input perm-check me-2" 
                                   type="checkbox" 
                                   value="{{ $permission->id }}" 
                                   name="permissions[]" 
                                   id="permission{{ $permission->id }}"
                                   style="width: 17px; height: 17px; cursor: pointer; border-radius: 4px; border: 1.5px solid #c4c7cc;"
                                   {{ $isChecked ? 'checked' : '' }}>
                            <label class="form-check-label text-dark mb-0 ms-1" for="permission{{ $permission->id }}" style="cursor: pointer; font-size: 14px; font-weight: 400; color: #4b465c;">
                                {{ $permission->descripcion ?? $permission->name }}
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Botones de Acción al Final --}}
                <div class="pt-3 border-top d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary fw-semibold px-4 me-2" style="background-color: #8592a3; border-color: #8592a3;">
                        Cerrar
                    </a>
                    <button type="submit" class="btn btn-primary fw-semibold px-4 shadow-sm" style="background-color: #7367f0; border-color: #7367f0;">
                        Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    /**
     * ============================================================================
     * [GUÍA DE SCRIPTS]: EDITAR ROL Y PERMISOS
     * ============================================================================
     * Permite modificar la descripción del rol y reconfigurar sus permisos.
     * Al guardar, RoleController@update sincroniza los cambios y limpia la caché de Spatie.
     */
    $(document).ready(function() {
        // [ACCIÓN 1: MARCAR TODOS LOS PERMISOS]
        $('#btn-select-all').on('click', function() {
            $('.perm-check').prop('checked', true);
        });

        // [ACCIÓN 2: DESMARCAR TODOS LOS PERMISOS]
        $('#btn-deselect-all').on('click', function() {
            $('.perm-check').prop('checked', false);
        });

        // [ALERTA SWEETALERT2: ERRORES DE VALIDACIÓN AL ACTUALIZAR]
        @if($errors->any())
            Swal.fire({
                icon: 'warning',
                title: 'Atención al actualizar rol',
                html: '<ul class="text-left mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
                confirmButtonColor: '#7367f0',
                confirmButtonText: 'Entendido'
            });
        @endif
    });
</script>
@endsection
