@extends('admin.template')

@section('content')
{{-- VISTA DEDICADA: REGISTRAR NUEVO BUS (CREATE) --}}
<div class="container-fluid px-4 py-4">

    {{-- Encabezado Principal con Botón de Regreso --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color: #4b465c;">Registrar Nueva Unidad de Bus</h3>
            <p class="text-muted mb-0">Formulario exclusivo para agregar vehículos a la flota.</p>
        </div>
        <div>
            <a href="{{ route('admin.buses.index') }}" class="btn btn-outline-secondary fw-semibold">
                <i class="fas fa-arrow-left me-1"></i> Volver a Buses
            </a>
        </div>
    </div>

    {{-- Formulario de Creación de Bus --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="fw-bold m-0" style="color: #7367f0;">
                <i class="fas fa-bus me-2"></i> Formulario de Unidad de Bus
            </h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.buses.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-secondary">Número de Unidad</label>
                        <input type="text" name="unidad" class="form-control form-control-lg" placeholder="Ej. Unidad #105" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-secondary">Placa del Vehículo</label>
                        <input type="text" name="placa" class="form-control form-control-lg" placeholder="Ej. ABC-123" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-secondary">Marca / Modelo</label>
                        <input type="text" name="marca" class="form-control form-control-lg" placeholder="Ej. Scania G450" required>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.buses.index') }}" class="btn btn-secondary fw-semibold px-4">Cancelar</a>
                    <button type="submit" class="btn text-white fw-bold px-4 shadow-sm" style="background-color: #7367f0; border-color: #7367f0;">
                        <i class="fas fa-check-circle me-1"></i> Guardar Unidad de Bus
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
     * [GUÍA DE SCRIPTS]: FORMULARIO DE REGISTRO DE BUSES
     * ============================================================================
     * 1. Regla de Negocio: La capacidad de 32 Asientos se asigna automáticamente
     *    en el controlador (RutaController@store) para mantener la flota estandarizada.
     * 2. Alertas: Si Laravel detecta errores de validación (ej. placa duplicada),
     *    se dispara una alerta SweetAlert2 de advertencia.
     */
    $(document).ready(function () {
        // [ALERTA SWEETALERT2: ERRORES DE VALIDACIÓN]
        @if($errors->any())
            Swal.fire({
                icon: 'warning',
                title: 'Campos requeridos',
                html: '<ul class="text-left mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
                confirmButtonColor: '#7367f0',
                confirmButtonText: 'Entendido'
            });
        @endif
    });
</script>
@endsection