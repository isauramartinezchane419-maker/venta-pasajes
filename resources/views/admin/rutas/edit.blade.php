@extends('admin.template')

@section('content')
{{-- VISTA DEDICADA: EDITAR RUTA (EDIT) --}}
<div class="container-fluid px-4 py-4">

    {{-- Encabezado Principal --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color: #4b465c;">Editar Ruta Interprovincial</h3>
            <p class="text-muted mb-0">Formulario exclusivo para modificar ciudades, tiempos y tarifas.</p>
        </div>
        <div>
            <a href="{{ route('admin.rutas.index') }}" class="btn btn-outline-secondary fw-semibold">
                <i class="fas fa-arrow-left me-1"></i> Volver a Rutas
            </a>
        </div>
    </div>

    {{-- Formulario de Edición de Ruta --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="fw-bold m-0" style="color: #7367f0;">
                <i class="fas fa-edit me-2"></i> Editar Ruta {{ $ruta['origen'] }} -> {{ $ruta['destino'] }}
            </h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.rutas.update', $ruta['id']) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary">Ciudad Origen</label>
                        <input type="text" name="origen" class="form-control form-control-lg" value="{{ $ruta['origen'] }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary">Ciudad Destino</label>
                        <input type="text" name="destino" class="form-control form-control-lg" value="{{ $ruta['destino'] }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-secondary">Duración Estimada</label>
                        <input type="text" name="duracion" class="form-control" value="{{ $ruta['duracion'] }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-secondary">Distancia (km)</label>
                        <input type="text" name="distancia" class="form-control" value="{{ $ruta['distancia'] }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-secondary">Precio Base (S/)</label>
                        <input type="number" step="0.50" name="precio_base" class="form-control form-control-lg fw-bold text-success" value="{{ $ruta['precio_base'] }}" required>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.rutas.index') }}" class="btn btn-secondary fw-semibold px-4">Cancelar</a>
                    <button type="submit" class="btn text-white fw-bold px-4 shadow-sm" style="background-color: #7367f0; border-color: #7367f0;">
                        <i class="fas fa-check-circle me-1"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection