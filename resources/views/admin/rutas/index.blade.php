@extends('admin.template')

@section('content')
<div class="row" id="basic-table">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <div class="card-title mb-0">
                    <h5 class="card-title mb-0 fw-bold d-flex align-items-center gap-2 text-dark">
                        <i class="fas fa-route text-primary mr-2"></i>
                        <span>Catálogo de Rutas Interprovinciales</span>
                    </h5>
                </div>
                <div class="card-tools ml-auto">
                    <a href="{{ route('admin.rutas.create') }}" class="btn btn-primary font-weight-bold shadow-sm ml-auto">
                        <i class="fas fa-plus mr-1"></i> Nueva Ruta
                    </a>
                </div>
            </div>

            <div class="p-3">
                <div class="table-responsive">
                    <table id="table" class="table table-hover table-sm align-middle mb-0" style="width: 100%;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Origen</th>
                                <th>Destino</th>
                                <th>Duración Estimada</th>
                                <th>Distancia</th>
                                <th>Precio Base</th>
                                <th width="12%" class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rutas as $ruta)
                                <tr>
                                    <td class="ps-3 fw-bold text-dark">{{ $ruta['origen'] }}</td>
                                    <td class="fw-bold" style="color: #7367f0;">
                                        <a href="javascript:void(0);" class="text-decoration-none fw-bold" style="color: #7367f0;"
                                            data-bs-toggle="modal" data-bs-target="#modalVerRuta{{ $ruta['id'] }}">
                                            {{ $ruta['destino'] }}
                                        </a>
                                    </td>
                                    <td class="small text-muted">{{ $ruta['duracion'] }}</td>
                                    <td class="small text-muted">{{ $ruta['distancia'] }}</td>
                                    <td class="fw-bold text-success">S/ {{ number_format($ruta['precio_base'], 2) }}</td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-actions btn-group-sm" role="group" aria-label="Acciones">
                                            {{-- BOTÓN VER --}}
                                            <button type="button" class="btn btn-info text-white" data-bs-toggle="modal"
                                                data-bs-target="#modalVerRuta{{ $ruta['id'] }}" title="Ver Detalles">
                                                <i class="fas fa-eye"></i>
                                            </button>

                                            {{-- BOTÓN EDITAR --}}
                                            <a href="{{ route('admin.rutas.edit', $ruta['id']) }}" class="btn btn-success text-white" title="Editar Ruta">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            {{-- BOTÓN ELIMINAR --}}
                                            <button type="button" class="btn btn-danger text-white btn-anular-ruta" data-id="{{ $ruta['id'] }}" title="Eliminar Ruta">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                        <form id="form-delete-ruta-{{ $ruta['id'] }}" action="{{ route('admin.rutas.destroy', $ruta['id']) }}" method="POST" class="d-none">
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
@foreach($rutas as $ruta)
<div class="modal fade" id="modalVerRuta{{ $ruta['id'] }}" tabindex="-1" aria-labelledby="modalVerRutaLabel{{ $ruta['id'] }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom bg-white py-3 px-4">
                <div class="d-flex align-items-center">
                    <div class="p-2 rounded me-2" style="background-color: #e8e7fd; color: #7367f0;">
                        <i class="ti ti-route fs-5"></i>
                    </div>
                    <h5 class="modal-title fw-bold m-0" style="color: #4b465c;" id="modalVerRutaLabel{{ $ruta['id'] }}">
                        Detalles de Ruta #{{ $ruta['id'] }}
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Ciudad Origen</small>
                        <span class="fw-bold fs-6" style="color: #4b465c;">{{ $ruta['origen'] }}</span>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Ciudad Destino</small>
                        <span class="fw-bold fs-6" style="color: #7367f0;">{{ $ruta['destino'] }}</span>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Duración Estimada</small>
                        <span class="fw-semibold text-secondary" style="font-size: 14px;">{{ $ruta['duracion'] }}</span>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Distancia Aproximada</small>
                        <span class="fw-semibold text-secondary" style="font-size: 14px;">{{ $ruta['distancia'] }}</span>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Precio Base de Pasaje</small>
                        <span class="fw-bold text-success fs-5">S/ {{ number_format($ruta['precio_base'], 2) }}</span>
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
     * [GUÍA DE SCRIPTS]: RUTAS INTERPROVINCIALES
     * ============================================================================
     * 1. DataTables: Paginación y búsqueda interactiva de ciudades y trayectos.
     * 2. SweetAlert2 (Éxito): Notificación verde de guardado o actualización.
     * 3. SweetAlert2 (Confirmación): Diálogo de advertencia antes de eliminar una ruta.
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
                    "searchPlaceholder": "Buscar ruta...",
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

        // [ALERTA SWEETALERT2: CONFIRMACIÓN PARA ELIMINAR RUTA]
        $(document).on('click', '.btn-anular-ruta', function (e) {
            e.preventDefault();
            const id = $(this).data('id');
            const form = $('#form-delete-ruta-' + id);

            Swal.fire({
                title: '¿Está seguro de eliminar esta ruta?',
                text: 'Esta acción eliminará el trayecto de la lista.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#7367f0',
                cancelButtonColor: '#8592a3',
                confirmButtonText: 'Sí, eliminar ruta',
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
