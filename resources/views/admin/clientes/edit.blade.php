@extends('admin.template')

@section('content')
{{-- VISTA DEDICADA: EDITAR CLIENTE (EDIT) --}}
<div class="container-fluid px-4 py-4">

    {{-- Encabezado Principal --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color: #4b465c;">Editar Datos de Pasajero / Cliente</h3>
            <p class="text-muted mb-0">Formulario exclusivo para modificar la información del cliente.</p>
        </div>
        <div>
            <a href="{{ route('admin.clientes.index') }}" class="btn btn-outline-secondary fw-semibold">
                <i class="fas fa-arrow-left me-1"></i> Volver a Clientes
            </a>
        </div>
    </div>

    {{-- Formulario de Edición de Cliente --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="fw-bold m-0" style="color: #7367f0;">
                <i class="fas fa-user-edit me-2"></i> Editar {{ $cliente->nombres }} {{ $cliente->apellidos }}
            </h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.clientes.update', $cliente->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-secondary">Tipo Documento</label>
                        <select name="tipo_documento" class="form-select form-select-lg" required>
                            <option value="DNI" {{ $cliente->tipo_documento == 'DNI' ? 'selected' : '' }}>DNI (Documento Nacional de Identidad)</option>
                            <option value="RUC" {{ $cliente->tipo_documento == 'RUC' ? 'selected' : '' }}>RUC (Registro Único de Contribuyentes)</option>
                            <option value="Pasaporte" {{ $cliente->tipo_documento == 'Pasaporte' ? 'selected' : '' }}>Pasaporte Extranjero</option>
                            <option value="CE" {{ $cliente->tipo_documento == 'CE' ? 'selected' : '' }}>Carnet de Extranjería</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-secondary">Número de Documento</label>
                        <input type="text" name="documento" class="form-control form-control-lg fw-bold" value="{{ $cliente->documento }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-secondary">Estado</label>
                        <select name="estado" class="form-select form-select-lg">
                            <option value="Activo" {{ $cliente->estado == 'Activo' ? 'selected' : '' }}>Activo</option>
                            <option value="Inactivo" {{ $cliente->estado == 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary">Nombres / Razón Social</label>
                        <input type="text" name="nombres" class="form-control form-control-lg" value="{{ $cliente->nombres }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary">Apellidos (Si aplica)</label>
                        <input type="text" name="apellidos" class="form-control form-control-lg" value="{{ $cliente->apellidos }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary">Celular / Teléfono de Contacto</label>
                        <input type="text" name="celular" class="form-control" value="{{ $cliente->celular }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary">Correo Electrónico</label>
                        <input type="email" name="email" class="form-control" value="{{ $cliente->email }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold text-secondary">Dirección de Domicilio / Fiscal</label>
                        <input type="text" name="direccion" class="form-control" value="{{ $cliente->direccion }}">
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.clientes.index') }}" class="btn btn-secondary fw-semibold px-4">Cancelar</a>
                    <button type="submit" class="btn text-white fw-bold px-4 shadow-sm" style="background-color: #7367f0; border-color: #7367f0;">
                        <i class="fas fa-check-circle me-1"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection