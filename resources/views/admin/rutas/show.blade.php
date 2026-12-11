@extends('admin.template')

@section('content')
{{-- VISTA DEDICADA: DETALLES DE RUTA (SHOW) --}}
<div class="container-fluid px-4 py-4">

    {{-- Encabezado Principal --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color: #4b465c;">Detalles de Ruta Interprovincial</h3>
            <p class="text-muted mb-0">Información del itinerario de viaje, distancia y tarifas base.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.rutas.edit', $ruta['id']) }}" class="btn text-white fw-bold shadow-sm" style="background-color: #7367f0; border-color: #7367f0;">
                <i class="fas fa-edit me-1"></i> Editar Ruta
            </a>
            <a href="{{ route('admin.rutas.index') }}" class="btn btn-outline-secondary fw-semibold">
                <i class="fas fa-arrow-left me-1"></i> Volver a Rutas
            </a>
        </div>
    </div>

    {{-- Tarjeta Estilo Modal Vuexy --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white border-bottom py-3 d-flex align-items-center">
            <div class="p-2 rounded me-2" style="background-color: #e8e7fd; color: #7367f0;">
                <i class="fas fa-route fs-5"></i>
            </div>
            <h5 class="fw-bold m-0" style="color: #4b465c;">
                Detalles de Ruta #{{ $ruta['id'] }} ({{ $ruta['origen'] }} -> {{ $ruta['destino'] }})
            </h5>
        </div>
        <div class="card-body p-4">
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
                    <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Precio Base Pasaje</small>
                    <span class="fw-bold text-success fs-5">S/ {{ number_format($ruta['precio_base'], 2) }}</span>
                </div>
                <div class="col-md-6">
                    <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Estado de Ruta</small>
                    <span class="badge bg-success px-3 py-2">Activa</span>
                </div>
            </div>

            <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                <a href="{{ route('admin.rutas.index') }}" class="btn btn-secondary fw-semibold px-4" style="background-color: #a1acb8; border-color: #a1acb8;">Cerrar</a>
            </div>
        </div>
    </div>

</div>
@endsection