@extends('admin.template')

@section('content')
<div class="row" id="basic-table">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <div class="card-title mb-0">
                    <h5 class="card-title mb-0 fw-bold d-flex align-items-center gap-2 text-dark">
                        <i class="fas fa-users text-primary mr-2"></i>
                        <span>clientes y pasajerosñ</span>
                    </h5>
                </div>
                <div class="card-tools ml-auto">
                    <a href="{{ route('admin.clientes.create') }}" class="btn btn-primary font-weight-bold shadow-sm ml-auto">
                        <i class="fas fa-plus mr-1"></i> Nuevo Cliente
                    </a>
                </div>
            </div>

            <div class="p-3">
                <div class="table-responsive">
                    <table id="table" class="table table-hover table-sm align-middle mb-0" style="width: 100%;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Documento</th>
                                <th>Nombres y Apellidos</th>
                                <th>Celular / Teléfono</th>
                                <th>Correo Electrónico</th>
                                <th>Estado</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($clientes as $cliente)
                                <tr>
                                    <td class="ps-3">
                                        <span class="badge bg-light text-dark border px-2 py-1 fs-6 fw-bold">
                                            {{ $cliente->tipo_documento }}: {{ $cliente->documento }}
                                        </span>
                                    </td>
                                    <td class="fw-bold text-dark">
                                        <a href="javascript:void(0);" class="text-decoration-none fw-bold" style="color: #7367f0;"
                                            data-bs-toggle="modal" data-bs-target="#modalVerCliente{{ $cliente->id }}">
                                            {{ $cliente->nombres }} {{ $cliente->apellidos }}
                                        </a>
                                    </td>
                                    <td class="small text-muted">{{ $cliente->celular ?? 'No registrado' }}</td>
                                    <td class="small text-muted">{{ $cliente->email ?? 'No registrado' }}</td>
                                    <td>
                                        @if($cliente->estado == 'Activo')
                                            <span class="badge bg-success">Activo</span>
                                        @else
                                            <span class="badge bg-secondary">Inactivo</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-actions btn-group-sm" role="group" aria-label="Acciones">
                                            {{-- BOTÓN VER --}}
                                            <button type="button" class="btn btn-info text-white" data-bs-toggle="modal"
                                                data-bs-target="#modalVerCliente{{ $cliente->id }}" title="Ver Detalles">
                                                <i class="fas fa-eye"></i>
                                            </button>

                                            {{-- BOTÓN EDITAR --}}
                                            <a href="{{ route('admin.clientes.edit', $cliente->id) }}"
                                                class="btn btn-success text-white" title="Editar Cliente">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            {{-- BOTÓN ELIMINAR --}}
                                            <button type="button" class="btn btn-danger text-white btn-anular-cliente"
                                                data-id="{{ $cliente->id }}" title="Eliminar Cliente">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                        <form id="form-delete-cliente-{{ $cliente->id }}" action="{{ route('admin.clientes.destroy', $cliente->id) }}" method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODALES FUERA DE LA TABLA (COMPATIBLE CON DATATABLES) --}}
@foreach($clientes as $cliente)
<div class="modal fade" id="modalVerCliente{{ $cliente->id }}" tabindex="-1"
    aria-labelledby="modalVerClienteLabel{{ $cliente->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom bg-white py-3 px-4">
                <div class="d-flex align-items-center">
                    <div class="p-2 rounded me-2"
                        style="background-color: #e8e7fd; color: #7367f0;">
                        <i class="ti ti-user-check fs-5"></i>
                    </div>
                    <h5 class="modal-title fw-bold m-0" style="color: #4b465c;"
                        id="modalVerClienteLabel{{ $cliente->id }}">
                        Ficha de Cliente: {{ $cliente->nombres }} {{ $cliente->apellidos }}
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1"
                            style="font-size: 11px; letter-spacing: 0.5px;">Tipo y N° Documento</small>
                        <span class="fw-bold fs-6" style="color: #4b465c;">{{ $cliente->tipo_documento }}: {{ $cliente->documento }}</span>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1"
                            style="font-size: 11px; letter-spacing: 0.5px;">Nombres Completos</small>
                        <span class="fw-bold fs-6" style="color: #7367f0;">{{ $cliente->nombres }} {{ $cliente->apellidos }}</span>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1"
                            style="font-size: 11px; letter-spacing: 0.5px;">Teléfono / Móvil</small>
                        <span class="fw-semibold text-secondary" style="font-size: 14px;">{{ $cliente->celular ?? 'No registrado' }}</span>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1"
                            style="font-size: 11px; letter-spacing: 0.5px;">Correo Electrónico</small>
                        <span class="fw-semibold text-dark" style="font-size: 14px;">{{ $cliente->email ?? 'No registrado' }}</span>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1"
                            style="font-size: 11px; letter-spacing: 0.5px;">Dirección</small>
                        <span class="fw-semibold text-secondary" style="font-size: 14px;">{{ $cliente->direccion ?? 'No especificada' }}</span>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1"
                            style="font-size: 11px; letter-spacing: 0.5px;">Estado de Cliente</small>
                        @if($cliente->estado == 'Activo')
                            <span class="badge bg-success px-3 py-2">Activo</span>
                        @else
                            <span class="badge bg-secondary px-3 py-2">Inactivo</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-3 px-4 justify-content-end">
                <button type="button" class="btn btn-secondary fw-semibold px-4" data-bs-dismiss="modal">Cerrar</button>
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
     * [GUÍA DE SCRIPTS]: GESTIÓN DE CLIENTES Y PASAJEROS
     * ============================================================================
     * 1. DataTables: Paginación y búsqueda rápida de clientes por DNI o nombre.
     * 2. SweetAlert2 (Éxito): Notificación verde tras registrar o actualizar.
     * 3. SweetAlert2 (Confirmación): Diálogo de advertencia antes de eliminar un cliente.
     */
    $(document).ready(function () {
        // 1. Inicialización de DataTables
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
                    "searchPlaceholder": "Buscar cliente...",
                    "zeroRecords": "Sin resultados encontrados",
                    "paginate": {
                        "first": "Primero",
                        "last": "Ultimo",
                        "next": "Siguiente",
                        "previous": "Anterior"
                    }
                },
                columnDefs  : [
                    { orderable: false, targets: 5 }
                ]
            });
        }

        // [ALERTA SWEETALERT2: NOTIFICACIÓN DE SESIÓN ÉXITOSA]
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: '¡Operación Exitosa!',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                showDenyButton: false,
                showCancelButton: false,
                timer: 2000,
                timerProgressBar: true
            });
        @endif

        // [ALERTA SWEETALERT2: CONFIRMACIÓN PARA ELIMINAR CLIENTE]
        $(document).on('click', '.btn-anular-cliente', function (e) {
            e.preventDefault();
            const id = $(this).data('id');
            const form = $('#form-delete-cliente-' + id);

            Swal.fire({
                title: '¿Está seguro de eliminar este cliente?',
                text: 'Esta acción eliminará al pasajero de la base de datos.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#7367f0',
                cancelButtonColor: '#8592a3',
                confirmButtonText: 'Sí, eliminar cliente',
                cancelButtonText: 'Cancelar',
                customClass: {
                    confirmButton: 'btn btn-primary me-2',
                    cancelButton: 'btn btn-label-secondary'
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endsection
