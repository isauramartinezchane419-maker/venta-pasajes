@extends('admin.template')

@section('content')
<div class="row" id="basic-table">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <div class="card-title mb-0">
                    <h5 class="card-title mb-0 fw-bold d-flex align-items-center gap-2 text-dark">
                        <i class="fas fa-bus text-primary mr-2"></i>
                        <span>Automoviles</span>
                    </h5>
                </div>
                <div class="card-tools ml-auto">
                    <a href="{{ route('admin.buses.create') }}" class="btn btn-primary font-weight-bold shadow-sm ml-auto">
                        <i class="fas fa-plus mr-1"></i> Nuevo Bus
                    </a>
                </div>
            </div>

            <div class="p-3">
                <div class="table-responsive">
                    <table id="table" class="table table-hover table-sm align-middle mb-0" style="width: 100%;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Unidad</th>
                                <th>Placa</th>
                                <th>Marca / Modelo</th>
                                <th>Configuración</th>
                                <th>Estado</th>
                                <th width="12%" class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($buses as $bus)
                                <tr>
                                    <td class="ps-3 fw-bold text-primary">
                                        <a href="javascript:void(0);" class="text-decoration-none fw-bold" style="color: #7367f0;"
                                            data-bs-toggle="modal" data-bs-target="#modalVerBus{{ $bus['id'] }}">
                                            {{ $bus['unidad'] }}
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border px-2 py-1 fs-6 fw-semibold">{{ $bus['placa'] }}</span>
                                    </td>
                                    <td>{{ $bus['marca'] }}</td>
                                    <td class="small text-muted">{{ $bus['piso'] ?? 'Piso Único / Regular 2+2' }}</td>
                                    <td>
                                        @if($bus['estado'] == 'Operativo')
                                            <span class="badge badge-success">Operativo</span>
                                        @else
                                            <span class="badge badge-warning text-dark">En Mantenimiento</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-actions btn-group-sm" role="group" aria-label="Acciones">
                                            {{-- BOTÓN VER --}}
                                            <button type="button" class="btn btn-info text-white" data-bs-toggle="modal"
                                                data-bs-target="#modalVerBus{{ $bus['id'] }}" title="Ver Detalles">
                                                <i class="fas fa-eye"></i>
                                            </button>

                                            {{-- BOTÓN EDITAR --}}
                                            <a href="{{ route('admin.buses.edit', $bus['id']) }}" class="btn btn-success text-white" title="Editar Bus">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            {{-- BOTÓN ELIMINAR --}}
                                            <button type="button" class="btn btn-danger text-white btn-anular-bus" data-id="{{ $bus['id'] }}" title="Eliminar Bus">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                        <form id="form-delete-bus-{{ $bus['id'] }}" action="{{ route('admin.buses.destroy', $bus['id']) }}" method="POST" class="d-none">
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
@foreach($buses as $bus)
<div class="modal fade" id="modalVerBus{{ $bus['id'] }}" tabindex="-1" aria-labelledby="modalVerBusLabel{{ $bus['id'] }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom bg-white py-3 px-4">
                <div class="d-flex align-items-center">
                    <div class="p-2 rounded me-2" style="background-color: #e8e7fd; color: #7367f0;">
                        <i class="ti ti-bus fs-5"></i>
                    </div>
                    <h5 class="modal-title fw-bold m-0" style="color: #4b465c;" id="modalVerBusLabel{{ $bus['id'] }}">
                        Detalles de {{ $bus['unidad'] }}
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Nombre de Unidad</small>
                        <span class="fw-bold fs-6" style="color: #4b465c;">{{ $bus['unidad'] }}</span>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Número de Placa</small>
                        <span class="badge bg-light text-dark border px-3 py-1 fs-6 fw-bold">{{ $bus['placa'] }}</span>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Marca / Carrocería</small>
                        <span class="fw-semibold text-secondary" style="font-size: 14px;">{{ $bus['marca'] }}</span>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Distribución de Asientos</small>
                        <span class="fw-semibold text-dark" style="font-size: 14px;">{{ $bus['piso'] ?? 'Piso Único / Regular 2+2' }}</span>
                    </div>
                    <div class="col-12">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Estado Operativo</small>
                        @if($bus['estado'] == 'Operativo')
                            <span class="badge bg-success px-3 py-2">Operativo</span>
                        @else
                            <span class="badge bg-warning text-dark px-3 py-2">En Mantenimiento</span>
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
     * [GUÍA DE SCRIPTS]: MÓDULO AUTOMOVILES
     * ============================================================================
     * Este bloque gestiona:
     * 1. La tabla interactiva con DataTables (búsqueda en vivo, paginación, filtros).
     * 2. Las alertas SweetAlert2 automáticas desde la sesión de Laravel.
     * 3. El modal interactivo de confirmación antes de eliminar una unidad.
     */
    $(document).ready(function () {

        /**
         * ------------------------------------------------------------------------
         * 1. INICIALIZACIÓN DE DATATABLES
         * ------------------------------------------------------------------------
         * Transforma la tabla HTML estándar (#table) en una tabla interactiva:
         * - paging: true       -> Habilita paginación por páginas.
         * - searching: true    -> Habilita barra de búsqueda en tiempo real.
         * - ordering: false    -> Mantiene el orden original de la base de datos.
         * - responsive: true   -> Se adapta a pantallas móviles y tablets.
         * - language           -> Diccionario completo en español.
         * - columnDefs         -> Deshabilita ordenamiento en la columna de acciones (target 5).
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
                    "searchPlaceholder": "Buscar bus...",
                    "zeroRecords": "Sin resultados encontrados",
                    "paginate": {
                        "first": "Primero",
                        "last": "Ultimo",
                        "next": "Siguiente",
                        "previous": "Anterior"
                    }
                },
                columnDefs  : [
                    { orderable: false, targets: 5 } // Columna de botones de acción
                ]
            });
        }

        /**
         * ------------------------------------------------------------------------
         * 2. [ALERTA SWEETALERT2: ÉXITO DE OPERACIÓN]
         * ------------------------------------------------------------------------
         * Se activa automáticamente cuando el controlador redirige con ->with('success', '...')
         * Muestra un popup verde con temporizador de 2 segundos sin bloquear la pantalla.
         */
        @if(session('success'))
            Swal.fire({
                icon: 'success',                             // Icono: Check verde animado
                title: '¡Operación Exitosa!',                // Título principal
                text: "{{ session('success') }}",            // Mensaje que envió el controlador
                showConfirmButton: false,                    // Oculta botón 'OK'
                showDenyButton: false,
                showCancelButton: false,
                timer: 2000,                                 // Se cierra solo tras 2000 ms (2 seg)
                timerProgressBar: true                       // Barra inferior de progreso
            });
        @endif

        /**
         * ------------------------------------------------------------------------
         * 3. [ALERTA SWEETALERT2: CONFIRMACIÓN PARA ELIMINAR BUS]
         * ------------------------------------------------------------------------
         * Intercepta el clic en el botón de eliminar (.btn-anular-bus).
         * Muestra un diálogo de advertencia antes de enviar el formulario de borrado.
         */
        $(document).on('click', '.btn-anular-bus', function (e) {
            e.preventDefault(); // Detiene el envío inmediato para pedir confirmación
            const id = $(this).data('id');
            const form = $('#form-delete-bus-' + id);

            Swal.fire({
                title: '¿Está seguro de eliminar este bus?',  // Pregunta clara al usuario
                text: 'Esta acción eliminará la unidad de la flota.',
                icon: 'warning',                             // Icono amarillo de advertencia
                showCancelButton: true,                      // Muestra botón de Cancelar
                confirmButtonColor: '#7367f0',               // Color morado corporativo
                cancelButtonColor: '#8592a3',                // Color gris neutro
                confirmButtonText: 'Sí, eliminar bus',       // Texto del botón positivo
                cancelButtonText: 'Cancelar',                // Texto del botón de cancelar
                customClass: {
                    confirmButton: 'btn btn-primary me-2',
                    cancelButton: 'btn btn-label-secondary'
                },
                buttonsStyling: false
            }).then((result) => {
                // Si el usuario presiona 'Sí, eliminar bus'
                if (result.isConfirmed) {
                    form.submit(); // Dispara el formulario DELETE hacia BusController@destroy
                }
            });
        });
    });
</script>
@endsection
