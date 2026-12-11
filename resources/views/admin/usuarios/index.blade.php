@extends('admin.template')

@section('content')
<div class="row" id="basic-table">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <div class="card-title mb-0">
                    <h5 class="card-title mb-0 fw-bold d-flex align-items-center gap-2 text-dark">
                        <i class="fas fa-users-cog text-primary mr-2"></i>
                        <span>Gestión de Usuarios</span>
                    </h5>
                </div>
                <div class="card-tools ml-auto">
                    <button class="btn btn-primary font-weight-bold shadow-sm btn-create ml-auto" tabindex="0">
                        <i class="fas fa-plus mr-1"></i> Nuevo Usuario
                    </button>
                </div>
            </div>
            <div class="p-3">
                <div class="table-responsive">
                    <table id="table" class="table table-sm table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="7%" class="text-center">#</th>
                                <th class="text-start">NOMBRES</th>
                                <th class="text-center">ROL</th>
                                <th width="12%" class="text-center">ACCIONES</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- MODALES: REGISTRAR, ACTUALIZAR Y ASIGNAR ROL --}}
    <!-- Modal Registrar Usuario -->
    <div class="modal fade" id="modalAddUser" data-bs-backdrop="static" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form id="form_save" class="modal-content" onsubmit="event.preventDefault()">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalAddUserTitle">Registrar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label for="nombres" class="form-label">Nombres</label>
                            <input type="text" id="nombres" class="form-control text-uppercase" name="nombres" />
                            <div class="invalid-feedback">El campo no debe estar vacío.</div>
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label for="user" class="form-label">Nombre de Usuario</label>
                            <input type="text" id="user" class="form-control text-lowercase" name="user" />
                            <div class="invalid-feedback">El campo no debe estar vacío.</div>
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password" id="password" class="form-control" name="password" />
                            <div class="invalid-feedback">El campo no debe estar vacío.</div>
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label" for="role">Asignar Rol</label>
                            <select class="form-select" id="role" name="role">
                                @foreach ($roles as $role)
                                    <option value="{{ $role->name }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 text-end pt-3 border-top mt-2">
                            <button type="button" class="btn btn-secondary font-weight-bold px-3 me-2" data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-primary font-weight-bold px-4 btn-save">
                                <span class="text-save"><i class="fas fa-check mr-1"></i> Guardar</span>
                                <span class="spinner-border spinner-border-sm me-1 d-none text-saving" role="status" aria-hidden="true"></span>
                                <span class="text-saving d-none">Guardando...</span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Editar Usuario -->
    <div class="modal fade" id="modalEditUser" data-bs-backdrop="static" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form id="form_edit" class="modal-content" onsubmit="event.preventDefault()">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold" id="modalEditUserTitle"><i class="fas fa-user-edit text-primary me-2"></i> Actualizar Usuario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label for="edit_nombres" class="form-label font-weight-bold">Nombres</label>
                            <input type="hidden" name="id" id="edit_id">
                            <input type="text" id="edit_nombres" class="form-control text-uppercase" name="nombres" />
                            <div class="invalid-feedback">El campo no debe estar vacío.</div>
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label for="edit_user" class="form-label font-weight-bold">Nombre de Usuario</label>
                            <input type="text" id="edit_user" class="form-control text-lowercase" name="user" />
                            <div class="invalid-feedback">El campo no debe estar vacío.</div>
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label for="edit_password" class="form-label font-weight-bold">Contraseña</label>
                            <input type="password" id="edit_password" class="form-control" name="password" placeholder="Dejar en blanco para mantener actual" />
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label font-weight-bold" for="edit_role">Asignar Rol</label>
                            <select class="form-select" id="edit_role" name="role">
                                @foreach ($roles as $role)
                                    <option value="{{ $role->name }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 text-end pt-3 border-top mt-2">
                            <button type="button" class="btn btn-secondary font-weight-bold px-3 me-2" data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-primary font-weight-bold px-4 btn-store">
                                <span class="text-store"><i class="fas fa-check mr-1"></i> Guardar</span>
                                <span class="spinner-border spinner-border-sm me-1 d-none text-storing" role="status" aria-hidden="true"></span>
                                <span class="text-storing d-none">Guardando...</span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Asignar Rol Específico -->
    <div class="modal fade" id="modalUpdateRole" data-bs-backdrop="static" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form id="form_update_role" class="modal-content" onsubmit="event.preventDefault()">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold" id="modalUpdateRoleTitle"><i class="fas fa-shield-alt text-primary me-2"></i> Asignar Rol</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label class="form-label font-weight-bold" for="usuario_role">Nombre</label>
                            <input type="hidden" name="id" id="role_user_id" />
                            <input type="text" id="usuario_role" class="form-control text-uppercase" name="usuario" disabled />
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label font-weight-bold">Seleccionar Rol</label>
                            <div id="wrapper_roles" class="mt-2"></div>
                        </div>

                        <div class="col-12 text-end pt-3 border-top mt-2">
                            <button type="button" class="btn btn-secondary font-weight-bold px-3 me-2" data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-primary font-weight-bold px-4 btn-save-role">
                                <span class="text-update-role"><i class="fas fa-check mr-1"></i> Guardar</span>
                                <span class="spinner-border spinner-border-sm me-1 text-saving-role d-none" role="status" aria-hidden="true"></span>
                                <span class="text-saving-role d-none">Guardando...</span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    let dataTable;

    function load_datatable() {
        if ($('#table').length) {
            dataTable = $('#table').DataTable({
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
                    "searchPlaceholder": "Buscar usuario...",
                    "zeroRecords": "Sin resultados encontrados",
                    "paginate": {
                        "first": "Primero",
                        "last": "Ultimo",
                        "next": "Siguiente",
                        "previous": "Anterior"
                    }
                },
                columnDefs  : [
                    { orderable: false, targets: 3 }
                ],
                ajax: "{{ route('admin.get_users') }}",
                columns: [
                    {
                        data: 'id',
                        className: 'text-center'
                    },
                    {
                        data: 'nombres',
                        className: 'text-start fw-bold'
                    },
                    {
                        data: 'rol',
                        className: 'text-center fw-semibold'
                    },
                    {
                        data: 'acciones',
                        className: 'text-center'
                    }
                ]
            });
        }
    }

    /**
     * ============================================================================
     * [GUÍA DE FUNCIÓN]: reload_table()
     * ============================================================================
     * Recarga los datos de la tabla vía AJAX sin recargar la página del navegador.
     * El argumento (null, false) hace que se mantenga en la página actual del paginador.
     */
    function reload_table() {
        if (dataTable) {
            dataTable.ajax.reload(null, false);
        } else if ($.fn.DataTable.isDataTable('#table')) {
            $('#table').DataTable().ajax.reload(null, false);
        }
    }

    /**
     * ============================================================================
     * [GUÍA DE ALERTAS]: toast_msg(msg, type) -> Notificaciones SweetAlert2
     * ============================================================================
     * Centraliza las alertas popup de SweetAlert2:
     * - 'success' : Icono verde, auto-cierre en 2.5 seg, título '¡Operación Exitosa!'.
     * - 'warning' : Icono amarillo, requiere clic en 'OK', título 'Atención'.
     * - 'error'   : Icono rojo, requiere confirmación, título 'Error'.
     */
    function toast_msg(msg, type = 'success') {
        let icon = type;
        if (type === 'danger') icon = 'error';
        if (type === 'primary') icon = 'info';

        Swal.fire({
            icon: icon,
            title: (icon === 'success' ? '¡Operación Exitosa!' : (icon === 'warning' ? 'Atención' : 'Error')),
            text: msg,
            timer: 2500,
            showConfirmButton: (icon === 'warning' || icon === 'error'),
            confirmButtonColor: '#7367f0',
            timerProgressBar: true
        });
    }

    $(document).ready(function() {
        // Inicializar la tabla interactiva
        load_datatable();

        /**
         * ------------------------------------------------------------------------
         * 1. ABRIR MODAL CREAR USUARIO
         * ------------------------------------------------------------------------
         * Limpia el formulario y abre el modal #modalAddUser.
         */
        $('body').on('click', '.btn-create', function(e) {
            e.preventDefault();
            $('#form_save').trigger('reset');
            $('#form_save input').removeClass('is-invalid');
            $('#modalAddUser').modal('show');
        });

        /**
         * ------------------------------------------------------------------------
         * 2. GUARDAR NUEVO USUARIO (Petición AJAX hacia UsuarioController@save)
         * ------------------------------------------------------------------------
         * - Valida campos vacíos en el cliente con alerta 'warning'.
         * - Envía los datos por AJAX POST.
         * - Si el servidor responde éxito: cierra el modal, muestra alerta verde 'success' y recarga la tabla.
         * - Si hay error (ej. usuario duplicado): muestra alerta roja 'error'.
         */
        $('body').on('click', '.btn-save', function(e) {
            e.preventDefault();
            let nombres = $('#form_save input[name="nombres"]'),
                user = $('#form_save input[name="user"]'),
                password = $('#form_save input[name="password"]');

            let isValid = true;
            if (nombres.val().trim() == '') { nombres.addClass('is-invalid'); isValid = false; }
            else { nombres.removeClass('is-invalid'); }

            if (user.val().trim() == '') { user.addClass('is-invalid'); isValid = false; }
            else { user.removeClass('is-invalid'); }

            if (password.val().trim() == '') { password.addClass('is-invalid'); isValid = false; }
            else { password.removeClass('is-invalid'); }

            // [ALERTA: VALIDACIÓN CLIENTE]
            if (!isValid) {
                toast_msg('Por favor complete todos los campos obligatorios.', 'warning');
                return;
            }

            let form = $('#form_save').serialize();
            $.ajax({
                url: "{{ route('admin.save_user') }}",
                method: 'POST',
                data: form,
                dataType: 'json',
                beforeSend: function() {
                    $('.btn-save').prop('disabled', true);
                    $('.text-saving').removeClass('d-none');
                    $('.text-save').addClass('d-none');
                },
                success: function(r) {
                    $('.btn-save').prop('disabled', false);
                    $('.text-saving').addClass('d-none');
                    $('.text-save').removeClass('d-none');

                    // [ALERTA: ADVERTENCIA SERVIDOR]
                    if (!r.status) {
                        toast_msg(r.msg, r.type || 'warning');
                        return;
                    }

                    // [ALERTA: ÉXITO AL REGISTRAR]
                    $('#modalAddUser').modal('hide');
                    $('#form_save').trigger('reset');
                    toast_msg(r.msg, 'success');
                    reload_table();
                },
                error: function(xhr) {
                    $('.btn-save').prop('disabled', false);
                    $('.text-saving').addClass('d-none');
                    $('.text-save').removeClass('d-none');
                    let errMsg = 'Error al registrar el usuario.';
                    if (xhr.responseJSON && xhr.responseJSON.msg) {
                        errMsg = xhr.responseJSON.msg;
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        errMsg = xhr.responseJSON.message;
                    }
                    // [ALERTA: ERROR SERVIDOR]
                    toast_msg(errMsg, 'error');
                }
            });
        });

        /**
         * ------------------------------------------------------------------------
         * 3. ABRIR MODAL EDITAR USUARIO (AJAX hacia UsuarioController@detail)
         * ------------------------------------------------------------------------
         * Trae los datos del usuario por ID y llena los inputs del modal #modalEditUser.
         */
        $('body').on('click', '.btn-detail', function(e) {
            e.preventDefault();
            let id = $(this).data('id');
            $.ajax({
                url: "{{ route('admin.detail_user') }}",
                method: 'POST',
                data: {
                    '_token': "{{ csrf_token() }}",
                    id: id
                },
                dataType: 'json',
                success: function(r) {
                    if (!r.status) {
                        toast_msg(r.msg, r.type || 'warning');
                        return;
                    }

                    $('#form_edit input[name="id"]').val(r.user.id);
                    $('#form_edit input[name="nombres"]').val(r.user.nombres);
                    $('#form_edit input[name="user"]').val(r.user.user);
                    $('#form_edit input[name="password"]').val('');
                    $('#form_edit select[name="role"]').val(r.user.role);

                    $('#modalEditUser').modal('show');
                },
                error: function(xhr) {
                    let errMsg = 'Error al obtener datos del usuario';
                    if (xhr.responseJSON && xhr.responseJSON.msg) errMsg = xhr.responseJSON.msg;
                    toast_msg(errMsg, 'error');
                }
            });
        });

        /**
         * ------------------------------------------------------------------------
         * 4. ACTUALIZAR USUARIO EDITADO (AJAX hacia UsuarioController@storeModal)
         * ------------------------------------------------------------------------
         */
        $('body').on('click', '.btn-store', function(e) {
            e.preventDefault();
            let nombres = $('#form_edit input[name="nombres"]'),
                user = $('#form_edit input[name="user"]');

            let isValid = true;
            if (nombres.val().trim() == '') { nombres.addClass('is-invalid'); isValid = false; }
            else { nombres.removeClass('is-invalid'); }

            if (user.val().trim() == '') { user.addClass('is-invalid'); isValid = false; }
            else { user.removeClass('is-invalid'); }

            // [ALERTA: CAMPOS REQUERIDOS AL EDITAR]
            if (!isValid) {
                toast_msg('Los campos Nombres y Nombre de Usuario son obligatorios.', 'warning');
                return;
            }

            let form = $('#form_edit').serialize();
            $.ajax({
                url: "{{ route('admin.store_user') }}",
                method: 'POST',
                data: form,
                dataType: 'json',
                beforeSend: function() {
                    $('.btn-store').prop('disabled', true);
                    $('.text-storing').removeClass('d-none');
                    $('.text-store').addClass('d-none');
                },
                success: function(r) {
                    $('.btn-store').prop('disabled', false);
                    $('.text-storing').addClass('d-none');
                    $('.text-store').removeClass('d-none');

                    if (!r.status) {
                        toast_msg(r.msg, r.type || 'warning');
                        return;
                    }

                    // [ALERTA: ÉXITO AL ACTUALIZAR]
                    $('#modalEditUser').modal('hide');
                    toast_msg(r.msg, 'success');
                    reload_table();
                },
                error: function(xhr) {
                    $('.btn-store').prop('disabled', false);
                    $('.text-storing').addClass('d-none');
                    $('.text-store').removeClass('d-none');
                    let errMsg = 'Error al actualizar el usuario.';
                    if (xhr.responseJSON && xhr.responseJSON.msg) errMsg = xhr.responseJSON.msg;
                    toast_msg(errMsg, 'error');
                }
            });
        });

        /**
         * ------------------------------------------------------------------------
         * 5. ABRIR MODAL ASIGNAR ROL (AJAX hacia UsuarioController@viewRole)
         * ------------------------------------------------------------------------
         */
        $('body').on('click', '.btn-view-roles', function(e) {
            e.preventDefault();
            let id = $(this).data('id');
            $.ajax({
                url: "{{ route('admin.view_role') }}",
                method: "POST",
                data: {
                    '_token': "{{ csrf_token() }}",
                    id: id
                },
                dataType: 'json',
                success: function(r) {
                    if (!r.status) {
                        toast_msg(r.msg, r.type || 'warning');
                        return;
                    }

                    $('#role_user_id').val(r.data.user.id);
                    $('#usuario_role').val(r.data.user.name);

                    let htmlRoles = '';
                    $.each(r.data.roles, function(index, role) {
                        let isChecked = (r.data.userRole == role.id) ? 'checked' : '';
                        htmlRoles += `
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="radio" value="${role.id}" name="role_id" id="role_${role.id}" ${isChecked}>
                                <label class="form-check-label font-weight-bold" for="role_${role.id}" style="cursor: pointer;">
                                    ${role.name}
                                </label>
                            </div>
                        `;
                    });

                    $('#wrapper_roles').html(htmlRoles);
                    $('#modalUpdateRole').modal('show');
                },
                error: function(xhr) {
                    let errMsg = 'Error al cargar roles del usuario.';
                    if (xhr.responseJSON && xhr.responseJSON.msg) errMsg = xhr.responseJSON.msg;
                    toast_msg(errMsg, 'error');
                }
            });
        });

        // 6. Guardar Rol Asignado
        $('body').on('click', '.btn-save-role', function(e) {
            e.preventDefault();
            let form = $('#form_update_role').serialize();
            $.ajax({
                url: "{{ route('admin.update_role') }}",
                method: 'POST',
                data: form,
                dataType: 'json',
                beforeSend: function() {
                    $('.btn-save-role').prop('disabled', true);
                    $('.text-saving-role').removeClass('d-none');
                    $('.text-update-role').addClass('d-none');
                },
                success: function(r) {
                    $('.btn-save-role').prop('disabled', false);
                    $('.text-saving-role').addClass('d-none');
                    $('.text-update-role').removeClass('d-none');

                    if (!r.status) {
                        toast_msg(r.msg, r.type || 'warning');
                        return;
                    }

                    // [ALERTA: ÉXITO AL ASIGNAR ROL]
                    $('#modalUpdateRole').modal('hide');
                    toast_msg(r.msg, 'success');
                    reload_table();
                },
                error: function(xhr) {
                    $('.btn-save-role').prop('disabled', false);
                    $('.text-saving-role').addClass('d-none');
                    $('.text-update-role').removeClass('d-none');
                    let errMsg = 'Error al actualizar el rol asignado.';
                    if (xhr.responseJSON && xhr.responseJSON.msg) errMsg = xhr.responseJSON.msg;
                    // [ALERTA: ERROR AL ASIGNAR ROL]
                    toast_msg(errMsg, 'error');
                }
            });
        });

        /**
         * ------------------------------------------------------------------------
         * 7. [ALERTA SWEETALERT2: CONFIRMACIÓN DE ELIMINACIÓN DE USUARIO]
         * ------------------------------------------------------------------------
         * Pregunta al operador si está seguro antes de borrar al usuario de la BD.
         * Si confirma, dispara la petición AJAX hacia UsuarioController@delete.
         */
        $('body').on('click', '.btn-confirm', function(e) {
            e.preventDefault();
            let id = $(this).data('id');

            // [ALERTA: DIÁLOGO DE ADVERTENCIA ROJO/CANCELABLE]
            Swal.fire({
                title: '¿Eliminar Usuario?',
                text: "¿Está seguro de eliminar este usuario del sistema?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-trash-alt mr-1"></i> Sí, eliminar',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#dc3545', // Color rojo para acción destructiva
                cancelButtonColor: '#6c757d'
            }).then(function(result) {
                if (result.isConfirmed || result.value) {
                    $.ajax({
                        url: "{{ route('admin.delete_user') }}",
                        method: 'POST',
                        data: {
                            '_token': "{{ csrf_token() }}",
                            id: id
                        },
                        dataType: 'json',
                        success: function(r) {
                            // [ALERTA: RECHAZO (Ej: Si intenta borrar al admin o a sí mismo)]
                            if (!r.status) {
                                toast_msg(r.msg, r.type || 'warning');
                                return;
                            }

                            // [ALERTA: ÉXITO AL ELIMINAR]
                            toast_msg(r.msg, 'success');
                            reload_table();
                        },
                        error: function(xhr) {
                            let errMsg = 'Error al eliminar el usuario.';
                            if (xhr.responseJSON && xhr.responseJSON.msg) errMsg = xhr.responseJSON.msg;
                            // [ALERTA: ERROR SERVIDOR]
                            toast_msg(errMsg, 'error');
                        }
                    });
                }
            });
        });

        /**
         * ------------------------------------------------------------------------
         * 8. [ALERTAS SWEETALERT2: MENSAJES DE SESIÓN FLASH LARAVEL]
         * ------------------------------------------------------------------------
         * Captura automáticamente session('success') o session('error') provenientes
         * de redirecciones tradicionales del backend.
         */
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: '¡Operación Exitosa!',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            });
        @endif
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Atención',
                text: "{{ session('error') }}",
                confirmButtonColor: '#7367f0'
            });
        @endif
    });
</script>
@endsection
