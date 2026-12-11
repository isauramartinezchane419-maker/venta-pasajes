@extends('admin.template')

@section('content')
{{-- VISTA DEDICADA: EDITAR SALIDA (EDIT) --}}
<div class="container-fluid px-4 py-4">

    {{-- Encabezado Principal --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color: #4b465c;">Editar Salida Programada</h3>
            <p class="text-muted mb-0">Formulario para modificar horarios, ruta, bus asignado y tarifas del itinerario.</p>
        </div>
        <div>
            <a href="{{ route('admin.salidas.index') }}" class="btn btn-outline-secondary fw-semibold">
                <i class="fas fa-arrow-left me-1"></i> Volver a Salidas
            </a>
        </div>
    </div>

    {{-- Formulario de Edición de Salida --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="fw-bold m-0" style="color: #7367f0;">
                <i class="fas fa-edit me-2"></i> Editar {{ $salida['codigo'] }} - {{ $salida['ruta'] }}
            </h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.salidas.update', $salida['id']) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary">Código de Salida</label>
                        <input type="text" name="codigo" class="form-control form-control-lg" value="{{ $salida['codigo'] }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary">Ruta Interprovincial</label>
                        <select name="ruta_id" class="form-select form-select-lg" required>
                            <option value="" disabled>Seleccionar Ruta...</option>
                            @foreach($rutas as $r)
                                <option value="{{ $r['id'] }}" {{ (isset($salida['ruta_id']) && $salida['ruta_id'] == $r['id']) ? 'selected' : '' }}>
                                    {{ $r['origen'] }} -> {{ $r['destino'] }} (S/ {{ number_format($r['precio_base'], 2) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary">Bus Asignado</label>
                        <select name="bus_id" class="form-select form-select-lg" required>
                            <option value="" disabled>Seleccionar Bus...</option>
                            @foreach($buses as $b)
                                <option value="{{ $b['id'] }}" {{ (isset($salida['bus_id']) && $salida['bus_id'] == $b['id']) ? 'selected' : '' }}>
                                    {{ $b['unidad'] }} ({{ $b['placa'] }}) - {{ $b['marca'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary">Fecha Programada</label>
                        <input type="date" name="fecha" class="form-control" value="{{ $salida['fecha'] }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-secondary">Hora de Salida</label>
                        <input type="time" name="hora_salida" class="form-control" value="{{ $salida['hora_salida'] }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-secondary">Hora de Llegada</label>
                        <input type="time" name="hora_llegada" class="form-control" value="{{ $salida['hora_llegada'] }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-secondary">Precio Pasaje (S/)</label>
                        <input type="number" step="0.50" name="precio" class="form-control form-control-lg fw-bold text-success" value="{{ $salida['precio'] }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary">Conductor / Chofer Principal (Opcional)</label>
                        <input type="text" name="chofer" class="form-control form-control-lg" value="{{ $salida['chofer'] ?? '' }}" placeholder="Ej. Carlos Mendoza">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary">Estado de Itinerario</label>
                        <select name="estado" class="form-select form-select-lg">
                            <option value="Programado" {{ $salida['estado'] == 'Programado' ? 'selected' : '' }}>Programado</option>
                            <option value="En Ruta" {{ $salida['estado'] == 'En Ruta' ? 'selected' : '' }}>En Ruta</option>
                            <option value="Finalizado" {{ $salida['estado'] == 'Finalizado' ? 'selected' : '' }}>Finalizado</option>
                        </select>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.salidas.index') }}" class="btn btn-secondary fw-semibold px-4">Cancelar</a>
                    <button type="submit" class="btn text-white fw-bold px-4 shadow-sm" style="background-color: #7367f0; border-color: #7367f0;">
                        <i class="fas fa-check-circle me-1"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
