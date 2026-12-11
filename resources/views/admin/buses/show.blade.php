@extends('admin.template')

@section('content')
{{-- VISTA DEDICADA: DETALLES DE BUS (SHOW) --}}
<div class="container-fluid px-4 py-4">

    {{-- Encabezado Principal --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color: #4b465c;">Detalles de la Unidad de Bus</h3>
            <p class="text-muted mb-0">Información técnica y estado operativo del vehículo.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.buses.edit', $bus['id']) }}" class="btn text-white fw-bold shadow-sm" style="background-color: #7367f0; border-color: #7367f0;">
                <i class="fas fa-edit me-1"></i> Editar Bus
            </a>
            <a href="{{ route('admin.buses.index') }}" class="btn btn-outline-secondary fw-semibold">
                <i class="fas fa-arrow-left me-1"></i> Volver a Buses
            </a>
        </div>
    </div>

    {{-- Tarjeta Estilo Modal Vuexy --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white border-bottom py-3 d-flex align-items-center">
            <div class="p-2 rounded me-2" style="background-color: #e8e7fd; color: #7367f0;">
                <i class="fas fa-bus fs-5"></i>
            </div>
            <h5 class="fw-bold m-0" style="color: #4b465c;">
                Detalles de {{ $bus['unidad'] }}
            </h5>
        </div>
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-6">
                    <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Número de Unidad</small>
                    <span class="fw-bold fs-6" style="color: #4b465c;">{{ $bus['unidad'] }}</span>
                </div>
                <div class="col-md-6">
                    <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Placa del Vehículo</small>
                    <span class="px-2 py-1 bg-light text-secondary rounded fw-bold border" style="font-size: 13px;">{{ $bus['placa'] }}</span>
                </div>
                <div class="col-md-6">
                    <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Marca / Modelo</small>
                    <span class="fw-semibold text-secondary" style="font-size: 14px;">{{ $bus['marca'] }}</span>
                </div>
                <div class="col-md-6">
                    <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Configuración</small>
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

            <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                <a href="{{ route('admin.buses.index') }}" class="btn btn-secondary fw-semibold px-4" style="background-color: #a1acb8; border-color: #a1acb8;">Cerrar</a>
            </div>
        </div>
    </div>

</div>
@endsection