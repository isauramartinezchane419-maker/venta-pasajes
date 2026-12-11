@extends('admin.template')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    {{-- Encabezado Principal con Botón de Regreso --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="ti ti-user-plus text-primary me-2"></i> Registrar Nuevo Usuario
            </h4>
            <p class="text-muted mb-0">Cree una cuenta para conceder acceso a los operadores y personal del sistema.</p>
        </div>
        <div>
            <a href="{{ route('admin.usuarios.index') }}" class="btn btn-outline-secondary waves-effect">
                <i class="ti ti-arrow-left me-1"></i> Volver a Usuarios
            </a>
        </div>
    </div>


    {{-- Formulario Principal en Tarjeta --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header border-bottom py-3">
            <h5 class="card-title mb-0 fw-bold">
                <i class="ti ti-id me-1 text-primary"></i> Datos de Acceso y Perfil de Usuario
            </h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.usuarios.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Nombre Completo <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="ti ti-user"></i></span>
                            <input type="text" name="name" class="form-control" placeholder="Ej. Juan Carlos Pérez Gómez" value="{{ old('name') }}" required autofocus />
                        </div>
                        <small class="text-muted">Nombre y apellidos para identificación en comprobantes y tickets.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Nombre de Usuario (Login) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">@</span>
                            <input type="text" name="user" class="form-control font-monospace" placeholder="ej. jperez" value="{{ old('user') }}" required />
                        </div>
                        <small class="text-muted">Identificador único con el que iniciará sesión en el sistema.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Correo Electrónico <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="ti ti-mail"></i></span>
                            <input type="email" name="email" class="form-control" placeholder="jperez@pasajes.com" value="{{ old('email') }}" required />
                        </div>
                        <small class="text-muted">Correo corporativo o personal para notificaciones.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Contraseña Inicial <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="ti ti-lock"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="Mínimo 4 caracteres" required />
                        </div>
                        <small class="text-muted">Contraseña segura para el primer acceso.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Rol Asignado <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="ti ti-shield-check"></i></span>
                            <select name="role" class="form-select" required>
                                <option value="" disabled {{ old('role') ? '' : 'selected' }}>-- Seleccionar Rol --</option>
                                @foreach($roles as $r)
                                    <option value="{{ $r->name }}" {{ old('role') == $r->name ? 'selected' : '' }}>
                                        {{ $r->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <small class="text-muted">Define los accesos y privilegios dentro del sistema.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Estado de la Cuenta</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="ti ti-toggle-right"></i></span>
                            <select name="estado" class="form-select">
                                <option value="1" {{ old('estado', '1') == '1' ? 'selected' : '' }}>Activo (Permite iniciar sesión)</option>
                                <option value="0" {{ old('estado') == '0' ? 'selected' : '' }}>Inactivo (Acceso bloqueado)</option>
                            </select>
                        </div>
                        <small class="text-muted">Si se desactiva, el usuario no podrá ingresar.</small>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.usuarios.index') }}" class="btn btn-label-secondary waves-effect">
                        Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary waves-effect waves-light">
                        <i class="ti ti-check me-1"></i> Guardar Usuario
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

