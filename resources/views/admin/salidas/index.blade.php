@extends('admin.template')

@section('content')
<div class="row" id="basic-table">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <div class="card-title mb-0">
                    <h5 class="card-title mb-0 fw-bold d-flex align-items-center gap-2 text-dark">
                        <i class="fas fa-calendar-alt text-primary mr-2"></i>
                        <span>Programación de Salidas y Horarios</span>
                    </h5>
                </div>
                <div class="card-tools ml-auto">
                    <a href="{{ route('admin.salidas.create') }}" class="btn btn-primary font-weight-bold shadow-sm ml-auto">
                        <i class="fas fa-plus mr-1"></i> Nueva Salida
                    </a>
                </div>
            </div>

            <div class="p-3">
                <div class="table-responsive">
                    <table id="table" class="table table-hover table-sm align-middle mb-0" style="width: 100%;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Código</th>
                                <th>Ruta</th>
                                <th>Bus Asignado</th>
                                <th>Fecha</th>
                                <th>Horario</th>
                                <th>Precio</th>
                                <th>Estado</th>
                                <th width="12%" class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($salidas as $salida)
                                <tr>
                                    <td class="ps-3 fw-bold">
                                        <a href="javascript:void(0);" class="text-decoration-none fw-bold" style="color: #7367f0;" data-bs-toggle="modal" data-bs-target="#modalVerSalida{{ $salida['id'] }}">
                                            {{ $salida['codigo'] }}
                                        </a>
                                    </td>
                                    <td class="fw-semibold text-dark">{{ $salida['ruta'] }}</td>
                                    <td class="small text-muted">{{ $salida['bus'] }}</td>
                                    <td>{{ $salida['fecha'] }}</td>
                                    <td class="small fw-semibold text-dark">{{ $salida['hora_salida'] }} - {{ $salida['hora_llegada'] }}</td>
                                    <td class="fw-bold text-success">S/ {{ number_format($salida['precio'], 2) }}</td>
                                    <td>
                                        @if($salida['estado'] == 'Programado')
                                            <span class="badge badge-primary">Programado</span>
                                        @elseif($salida['estado'] == 'En Ruta')
                                            <span class="badge badge-warning text-dark">En Ruta</span>
                                        @else
                                            <span class="badge badge-secondary">Finalizado</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-actions btn-group-sm" role="group" aria-label="Acciones">
                                            {{-- BOTÓN VER --}}
                                            <button type="button" class="btn btn-info text-white" data-bs-toggle="modal" data-bs-target="#modalVerSalida{{ $salida['id'] }}" title="Ver Detalles">
                                                <i class="fas fa-eye"></i>
                                            </button>

                                            {{-- BOTÓN EDITAR --}}
                                            <a href="{{ route('admin.salidas.edit', $salida['id']) }}" class="btn btn-success text-white" title="Editar Salida">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            {{-- BOTÓN ELIMINAR --}}
                                            <button type="button" class="btn btn-danger text-white btn-anular-salida" data-id="{{ $salida['id'] }}" title="Eliminar Salida">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                        <form id="form-delete-salida-{{ $salida['id'] }}" action="{{ route('admin.salidas.destroy', $salida['id']) }}" method="POST" class="d-none">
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
@foreach($salidas as $salida)
<div class="modal fade" id="modalVerSalida{{ $salida['id'] }}" tabindex="-1" aria-labelledby="modalVerSalidaLabel{{ $salida['id'] }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom bg-white py-3 px-4">
                <div class="d-flex align-items-center">
                    <div class="p-2 rounded me-2" style="background-color: #e8e7fd; color: #7367f0;">
                        <i class="ti ti-calendar fs-5"></i>
                    </div>
                    <h5 class="modal-title fw-bold m-0" style="color: #4b465c;" id="modalVerSalidaLabel{{ $salida['id'] }}">
                        Detalles de Salida {{ $salida['codigo'] }}
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Código de Salida</small>
                        <span class="fw-bold fs-6" style="color: #4b465c;">{{ $salida['codigo'] }}</span>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Fecha Programada</small>
                        <div>
                            <span class="px-3 py-1 bg-light text-secondary rounded fw-bold border" style="font-size: 13px;">{{ $salida['fecha'] }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Ruta Interprovincial</small>
                        <span class="fw-bold fs-6" style="color: #7367f0;">{{ $salida['ruta'] }}</span>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Bus Asignado</small>
                        <span class="fw-semibold text-secondary" style="font-size: 14px;">{{ $salida['bus'] }}</span>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Horario de Viaje</small>
                        <span class="fw-semibold text-dark" style="font-size: 14px;">{{ $salida['hora_salida'] }} - {{ $salida['hora_llegada'] }}</span>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Precio del Pasaje</small>
                        <span class="fw-bold text-success fs-5">S/ {{ number_format($salida['precio'], 2) }}</span>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Estado del Itinerario</small>
                        @if($salida['estado'] == 'Programado')
                            <span class="badge px-3 py-2" style="background-color: #7367f0; color: #fff;">Programado</span>
                        @elseif($salida['estado'] == 'En Ruta')
                            <span class="badge bg-warning text-dark px-3 py-2">En Ruta</span>
                        @else
                            <span class="badge bg-secondary px-3 py-2">Finalizado</span>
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
     * [GUÍA DE SCRIPTS]: SALIDAS PROGRAMADAS
     * ============================================================================
     * 1. DataTables: Paginación y búsqueda de viajes programados con traducción en español.
     * 2. SweetAlert2 (Éxito): Notificación verde de guardado o actualización.
     * 3. SweetAlert2 (Confirmación): Diálogo de advertencia antes de eliminar una salida.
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
                    "searchPlaceholder": "Buscar salida...",
                    "zeroRecords": "Sin resultados encontrados",
                    "paginate": {
                        "first": "Primero",
                        "last": "Ultimo",
                        "next": "Siguiente",
                        "previous": "Anterior"
                    }
                },
                columnDefs  : [
                    { orderable: false, targets: 7 }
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

        // [ALERTA SWEETALERT2: CONFIRMACIÓN PARA ELIMINAR SALIDA]
        $(document).on('click', '.btn-anular-salida', function (e) {
            e.preventDefault();
            const id = $(this).data('id');
            const form = $('#form-delete-salida-' + id);

            Swal.fire({
                title: '¿Está seguro de eliminar esta salida?',
                text: 'Esta acción eliminará el itinerario programado.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#7367f0',
                cancelButtonColor: '#8592a3',
                confirmButtonText: 'Sí, eliminar salida',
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
