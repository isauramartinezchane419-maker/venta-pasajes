@extends('admin.template')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    {{-- Encabezado Principal con Botón de Regreso --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="ti ti-user-edit text-primary me-2"></i> Editar Usuario: {{ $user->name }}
            </h4>
            <p class="text-muted mb-0">Modifique las credenciales, rol asignado o estado de acceso al sistema.</p>
        </div>
        <div>
            <a href="{{ route('admin.usuarios.index') }}" class="btn btn-outline-secondary waves-effect">
                <i class="ti ti-arrow-left me-1"></i> Volver a Usuarios
            </a>
        </div>
    </div>


    {{-- Formulario Principal en Tarjeta --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-bold">
                <i class="ti ti-pencil me-1 text-primary"></i> Modificar Datos del Usuario
            </h5>
            <span class="badge {{ $user->estado == '1' ? 'bg-label-success' : 'bg-label-danger' }} fw-bold">
                <i class="ti {{ $user->estado == '1' ? 'ti-circle-check' : 'ti-circle-x' }} me-1"></i>
                {{ $user->estado == '1' ? 'Cuenta Activa' : 'Cuenta Inactiva' }}
            </span>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.usuarios.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Nombre Completo <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="ti ti-user"></i></span>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required />
                        </div>
                        <small class="text-muted">Nombre y apellidos para identificación del operador.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Nombre de Usuario (Login) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">@</span>
                            <input type="text" name="user" class="form-control font-monospace" value="{{ old('user', $user->user) }}" required />
                        </div>
                        <small class="text-muted">Usuario para iniciar sesión en el panel.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Correo Electrónico <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="ti ti-mail"></i></span>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required />
                        </div>
                        <small class="text-muted">Dirección de email registrada.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Nueva Contraseña <span class="text-muted fw-normal">(Opcional)</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="ti ti-lock"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="Dejar en blanco para mantener la actual" />
                        </div>
                        <small class="text-muted">Solo ingrese un valor si desea cambiar la clave.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Rol Asignado <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="ti ti-shield-check"></i></span>
                            <select name="role" class="form-select" required>
                                @php
                                    $currentRole = $user->roles->first() ? $user->roles->first()->name : '';
                                    $selectedRole = old('role', $currentRole);
                                @endphp
                                @foreach($roles as $r)
                                    <option value="{{ $r->name }}" {{ $selectedRole == $r->name ? 'selected' : '' }}>
                                        {{ $r->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <small class="text-muted">Permisos y accesos vinculados al perfil.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Estado de la Cuenta <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="ti ti-toggle-right"></i></span>
                            <select name="estado" class="form-select" required>
                                <option value="1" {{ old('estado', $user->estado) == '1' ? 'selected' : '' }}>Activo (Permite iniciar sesión)</option>
                                <option value="0" {{ old('estado', $user->estado) == '0' ? 'selected' : '' }}>Inactivo (Acceso bloqueado)</option>
                            </select>
                        </div>
                        <small class="text-muted">Estado actual de la cuenta del usuario.</small>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.usuarios.index') }}" class="btn btn-label-secondary waves-effect">
                        Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary waves-effect waves-light">
                        <i class="ti ti-check me-1"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

