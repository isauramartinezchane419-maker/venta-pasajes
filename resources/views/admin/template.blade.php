<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Transportes AMÉRICA - Sistema de Pasajes</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favicon.ico') }}" />

  <!-- Google Font: Source Sans Pro -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:ital,wght@0,300;0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">

  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/fontawesome.css') }}" />
  <!-- Tabler Icons (Compatibilidad con vistas previas) -->
  <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/tabler-icons.css') }}" />

  <!-- AdminLTE 3 CSS Principal -->
  <link rel="stylesheet" href="{{ asset('adminlte/css/adminlte.min.css') }}" />

  <!-- Plugins CSS -->
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}" />

  @yield('styles')

  <style>
    /* Estilos de personalización limpia para AdminLTE */
    body {
      font-family: 'Source Sans Pro', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }

    .brand-link {
      background-color: #1a2238 !important;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
    }

    .main-sidebar {
      background-color: #111827 !important;
    }

    .sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link.active,
    .sidebar-light-primary .nav-sidebar>.nav-item>.nav-link.active {
      background-color: #f97316 !important;
      color: #ffffff !important;
      box-shadow: 0 2px 6px rgba(249, 115, 22, 0.4);
    }

    .main-header {
      border-bottom: 1px solid #e5e7eb !important;
    }

    /* Grupo de Botones de Acción (Ver, Editar, Eliminar) estilo compacto y limpio */
    .btn-group-actions {
      display: inline-flex !important;
      vertical-align: middle;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
      border-radius: 4px;
      overflow: hidden;
    }

    .btn-group-actions .btn {
      padding: 0.3rem 0.6rem !important;
      font-size: 0.85rem !important;
      color: #ffffff !important;
      border: none !important;
      border-radius: 0 !important;
      display: inline-flex !important;
      align-items: center;
      justify-content: center;
      line-height: 1.2 !important;
      transition: opacity 0.15s ease-in-out;
    }

    .btn-group-actions .btn:first-child {
      border-top-left-radius: 4px !important;
      border-bottom-left-radius: 4px !important;
    }

    .btn-group-actions .btn:last-child {
      border-top-right-radius: 4px !important;
      border-bottom-right-radius: 4px !important;
    }

    .btn-group-actions .btn:hover {
      opacity: 0.88;
    }

    .btn-group-actions .btn-info {
      background-color: #17a2b8 !important;
    }

    .btn-group-actions .btn-success {
      background-color: #28a745 !important;
    }

    .btn-group-actions .btn-danger {
      background-color: #dc3545 !important;
    }

    /* Modales centrados con sombra suave */
    .modal-content {
      border-radius: 8px !important;
      border: none !important;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2) !important;
    }

    /* Tablas estilizadas */
    table.dataTable thead th {
      border-top: none;
      font-size: 0.88rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.3px;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
      background: #f97316 !important;
      border-color: #f97316 !important;
      color: #fff !important;
      border-radius: 4px;
    }

    /* Compatibilidad total BS4 / BS5 para todas las vistas */
    .me-1 { margin-right: 0.25rem !important; }
    .me-2 { margin-right: 0.5rem !important; }
    .me-3 { margin-right: 1rem !important; }
    .ms-1 { margin-left: 0.25rem !important; }
    .ms-2 { margin-left: 0.5rem !important; }
    .ms-3 { margin-left: 1rem !important; }
    .ms-auto { margin-left: auto !important; }
    .pe-1 { padding-right: 0.25rem !important; }
    .pe-2 { padding-right: 0.5rem !important; }
    .pe-3 { padding-right: 1rem !important; }
    .ps-1 { padding-left: 0.25rem !important; }
    .ps-2 { padding-left: 0.5rem !important; }
    .ps-3 { padding-left: 1rem !important; }

    .fw-bold { font-weight: 700 !important; }
    .fw-semibold { font-weight: 600 !important; }
    .fw-normal { font-weight: 400 !important; }

    .fs-1 { font-size: 2.25rem !important; }
    .fs-2 { font-size: 1.75rem !important; }
    .fs-3 { font-size: 1.5rem !important; }
    .fs-4 { font-size: 1.25rem !important; }
    .fs-5 { font-size: 1.1rem !important; }
    .fs-6 { font-size: 0.95rem !important; }
    .fs-7 { font-size: 0.85rem !important; }
    .fs-8 { font-size: 0.75rem !important; }

    .gap-1 { gap: 0.25rem !important; }
    .gap-2 { gap: 0.5rem !important; }
    .gap-3 { gap: 1rem !important; }
    .gap-4 { gap: 1.5rem !important; }
    .gy-2 > * { margin-bottom: 0.5rem; }
    .gy-3 > * { margin-bottom: 1rem; }
    .gy-4 > * { margin-bottom: 1.5rem; }

    .form-select {
      display: block;
      width: 100%;
      padding: .375rem 2.25rem .375rem .75rem;
      font-size: 1rem;
      font-weight: 400;
      line-height: 1.5;
      color: #212529;
      background-color: #fff;
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
      background-repeat: no-repeat;
      background-position: right .75rem center;
      background-size: 16px 12px;
      border: 1px solid #ced4da;
      border-radius: .25rem;
      appearance: none;
    }

    .bg-label-primary { background-color: rgba(0, 123, 255, 0.12) !important; color: #007bff !important; }
    .bg-label-success { background-color: rgba(40, 167, 69, 0.12) !important; color: #28a745 !important; }
    .bg-label-info    { background-color: rgba(23, 162, 184, 0.12) !important; color: #17a2b8 !important; }
    .bg-label-warning { background-color: rgba(255, 193, 7, 0.18) !important; color: #856404 !important; }
    .bg-label-danger  { background-color: rgba(220, 53, 69, 0.12) !important; color: #dc3545 !important; }
    .bg-label-secondary { background-color: rgba(108, 117, 125, 0.12) !important; color: #6c757d !important; }

    /* Alineación de cabeceras de tarjeta y botones de acción a la extrema derecha */
    .card-header.d-flex,
    .card-header.justify-content-between {
      display: flex !important;
      justify-content: space-between !important;
      align-items: center !important;
      width: 100% !important;
    }
    .card-header::after,
    .card-header::before {
      display: none !important;
      content: none !important;
    }
    .card-header .card-title {
      float: none !important;
      margin-bottom: 0 !important;
    }
    .card-header .card-tools,
    .card-header .dt-button.create-new,
    .card-header a.btn:not(.btn-tool),
    .card-header button.btn:not(.btn-tool),
    .card-header .btn-create {
      margin-left: auto !important;
      flex-shrink: 0 !important;
    }

    /* Estilo moderno y suave para alertas del sistema (reemplaza bloques rojos chillones) */
    .alert-danger {
      background-color: #fef2f2 !important;
      border: 1px solid #fecaca !important;
      border-left: 5px solid #ef4444 !important;
      color: #991b1b !important;
      border-radius: 8px !important;
      position: relative !important;
      padding: 1rem 1.25rem !important;
    }
    .alert-danger .alert-heading {
      color: #7f1d1d !important;
      font-weight: 700 !important;
    }
    .alert-danger li, .alert-danger ul {
      color: #991b1b !important;
    }
    .alert-success {
      background-color: #f0fdf4 !important;
      border: 1px solid #bbf7d0 !important;
      border-left: 5px solid #22c55e !important;
      color: #166534 !important;
      border-radius: 8px !important;
      position: relative !important;
    }
    .alert-warning {
      background-color: #fffbeb !important;
      border: 1px solid #fde68a !important;
      border-left: 5px solid #f59e0b !important;
      color: #92400e !important;
      border-radius: 8px !important;
      position: relative !important;
    }
    .alert-info {
      background-color: #f0f9ff !important;
      border: 1px solid #bae6fd !important;
      border-left: 5px solid #0ea5e9 !important;
      color: #075985 !important;
      border-radius: 8px !important;
      position: relative !important;
    }
    .alert .close, .alert .btn-close {
      position: absolute !important;
      top: 12px !important;
      right: 15px !important;
      float: none !important;
      background: transparent !important;
      border: none !important;
      font-size: 1.4rem !important;
      line-height: 1 !important;
      color: inherit !important;
      opacity: 0.5 !important;
      cursor: pointer !important;
      padding: 0 !important;
      transition: opacity 0.2s ease;
    }
    .alert .close:hover, .alert .btn-close:hover {
      opacity: 1 !important;
    }

    /* Soporte universal para botones de cierre .btn-close (BS5 en BS4/AdminLTE) */
    .btn-close {
      box-sizing: content-box;
      width: 1em;
      height: 1em;
      padding: .25em .25em;
      color: #000;
      background: transparent url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23000'%3e%3cpath d='M.293.293a1 1 0 011.414 0L8 6.586 14.293.293a1 1 0 111.414 1.414L9.414 8l6.293 6.293a1 1 0 01-1.414 1.414L8 9.414l-6.293 6.293a1 1 0 01-1.414-1.414L6.586 8 .293 1.707a1 1 0 010-1.414z'/%3e%3c/svg%3e") center/1em auto no-repeat !important;
      border: 0 !important;
      border-radius: .25rem;
      opacity: .5;
      cursor: pointer;
    }
    .btn-close:hover {
      opacity: .85;
    }
  </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed text-sm">
  <div class="wrapper">

    <!-- 1. Barra de Navegación Superior (Navbar) -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
      <!-- Botones Izquierdos -->
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-widget="pushmenu" href="#" role="button" title="Colapsar Menú">
            <i class="fas fa-bars"></i>
          </a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
          <span class="nav-link font-weight-bold text-dark">
            <i class="fas fa-bus mr-1" style="color: #f97316;"></i> Transportes AMÉRICA &bull; Sistema de Venta de Pasajes
          </span>
        </li>
      </ul>

      <!-- Botones Derechos -->
      <ul class="navbar-nav ml-auto align-items-center">
        <!-- Pantalla Completa -->
        <li class="nav-item">
          <a class="nav-link" data-widget="fullscreen" href="#" role="button" title="Pantalla Completa">
            <i class="fas fa-expand-arrows-alt"></i>
          </a>
        </li>

        <!-- Menú de Usuario -->
        <li class="nav-item dropdown user-menu">
          <a href="#" class="nav-link dropdown-toggle d-flex align-items-center" data-toggle="dropdown" aria-expanded="false">
            <span class="img-circle elevation-1 bg-dark text-white d-inline-flex align-items-center justify-content-center font-weight-bold mr-2" style="width: 32px; height: 32px; background-color: #1a2238 !important; border: 1.5px solid #f97316;">
              {{ strtoupper(substr(Auth::user()?->name ?? 'A', 0, 1)) }}
            </span>
            <span class="d-none d-md-inline font-weight-bold text-dark">{{ Auth::user()?->name ?? 'Usuario' }}</span>
            <i class="fas fa-angle-down ml-1 text-muted" style="font-size: 0.75rem;"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right shadow-sm border-0" style="border-radius: 8px;">
            <!-- Cabecera Usuario -->
            <li class="user-header bg-dark text-white" style="background: linear-gradient(135deg, #1a2238 0%, #0d121f 100%);">
              <span class="img-circle elevation-2 bg-white text-dark d-inline-flex align-items-center justify-content-center font-weight-bold mx-auto mb-2" style="width: 60px; height: 60px; font-size: 24px; color: #f97316 !important;">
                {{ strtoupper(substr(Auth::user()?->name ?? 'A', 0, 1)) }}
              </span>
              <p class="mb-0 font-weight-bold">
                {{ Auth::user()?->name ?? 'Usuario' }}
                <small class="d-block text-warning">{{ Auth::user()?->roles?->first()?->name ?? 'Administrador' }}</small>
              </p>
            </li>
            <!-- Cuerpo del Menú -->
            <li class="user-footer d-flex justify-content-between p-2">
              <a href="{{ route('home') }}" class="btn btn-default btn-sm btn-flat">
                <i class="fas fa-tachometer-alt mr-1"></i> Dashboard
              </a>
              <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm btn-flat">
                  <i class="fas fa-sign-out-alt mr-1"></i> Cerrar Sesión
                </button>
              </form>
            </li>
          </ul>
        </li>
      </ul>
    </nav>
    <!-- /Navbar -->

    <!-- 2. Barra Lateral (Sidebar) -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
      <!-- Logo y Marca -->
      <a href="{{ route('home') }}" class="brand-link d-flex align-items-center">
        <span class="brand-image img-circle elevation-2 d-inline-flex align-items-center justify-content-center" style="opacity: 1; width: 34px; height: 34px; background: #f97316; color: #fff; font-size: 15px;">
          <i class="fas fa-bus"></i>
        </span>
        <span class="brand-text font-weight-bold text-white ml-2" style="font-size: 1.05rem; letter-spacing: 0.4px;">
          Transportes <span style="color: #f97316;">AMÉRICA</span>
        </span>
      </a>

      <!-- Contenido del Sidebar -->
      <div class="sidebar">
        <!-- Panel de Usuario -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center border-bottom" style="border-color: rgba(255,255,255,0.1) !important;">
          <div class="image">
            <span class="img-circle elevation-1 d-inline-flex align-items-center justify-content-center font-weight-bold text-white" style="width: 32px; height: 32px; background: #f97316;">
              {{ strtoupper(substr(Auth::user()?->name ?? 'A', 0, 1)) }}
            </span>
          </div>
          <div class="info">
            <a href="{{ route('home') }}" class="d-block font-weight-bold text-white text-truncate" style="max-width: 150px;">
              {{ Auth::user()?->name ?? 'Usuario' }}
            </a>
            <span class="badge badge-warning text-dark px-2 py-0" style="font-size: 0.72rem;">
              {{ Auth::user()?->roles?->first()?->name ?? 'Administrador' }}
            </span>
          </div>
        </div>

        <!-- Menú de Navegación -->
        <nav class="mt-2">
          {{--
            ====================================================================
            [GUÍA DE ROLES Y PERMISOS]: MENÚ LATERAL CON DIRECTIVAS @can
            ====================================================================
            Cada opción del menú está protegida por la directiva de Laravel:
            @can('nombre.permiso') ... @endcan

            1. Si el usuario tiene el rol 'ADMIN':
               -> La regla Gate::before en AppServiceProvider.php retorna true,
                  mostrando todas las opciones del sistema.
            2. Si el usuario tiene otro rol (ej. 'CAJERO'):
               -> Laravel evalúa si su rol tiene asignado ese permiso específico.
                  Si no lo tiene, la opción desaparece del menú automáticamente.
          --}}
          <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">
            
            <li class="nav-header text-uppercase font-weight-bold" style="color: #9ca3af; font-size: 0.75rem; letter-spacing: 0.5px;">MENÚ PRINCIPAL</li>

            <!-- Dashboard -->
            <li class="nav-item">
              <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p>Dashboard</p>
              </a>
            </li>

            <!-- Venta de Pasajes -->
            @can('admin.ventas')
            <li class="nav-item">
              <a href="{{ route('admin.ventas') }}" class="nav-link {{ request()->routeIs('admin.ventas') ? 'active' : '' }}">
                <i class="nav-icon fas fa-ticket-alt"></i>
                <p>Venta de Pasajes</p>
              </a>
            </li>
            @endcan

            <!-- Listado de Ventas -->
            @can('admin.ventas.listado')
            <li class="nav-item">
              <a href="{{ route('admin.ventas.listado') }}" class="nav-link {{ request()->routeIs('admin.ventas.listado') ? 'active' : '' }}">
                <i class="nav-icon fas fa-list-alt"></i>
                <p>Listado de Ventas</p>
              </a>
            </li>
            @endcan

            <!-- Clientes / Pasajeros -->
            @can('admin.clientes')
            <li class="nav-item">
              <a href="{{ route('admin.clientes.index') }}" class="nav-link {{ request()->routeIs('admin.clientes*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-users"></i>
                <p>Clientes / Pasajeros</p>
              </a>
            </li>
            @endcan

            <!-- Rutas y Salidas (Submenú Treeview) -->
            @if(auth()->user()?->can('admin.salidas') || auth()->user()?->can('admin.rutas') || auth()->user()?->can('admin.buses'))
            <li class="nav-item {{ request()->routeIs('admin.salidas*', 'admin.rutas*', 'admin.buses*') ? 'menu-open' : '' }}">
              <a href="#" class="nav-link {{ request()->routeIs('admin.salidas*', 'admin.rutas*', 'admin.buses*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-map-marked-alt"></i>
                <p>
                  Rutas y Salidas
                  <i class="right fas fa-angle-left"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                @can('admin.salidas')
                <li class="nav-item">
                  <a href="{{ route('admin.salidas.index') }}" class="nav-link {{ request()->routeIs('admin.salidas*') ? 'active' : '' }}">
                    <i class="far fa-circle nav-icon text-info"></i>
                    <p>Salidas Programadas</p>
                  </a>
                </li>
                @endcan
                @can('admin.rutas')
                <li class="nav-item">
                  <a href="{{ route('admin.rutas.index') }}" class="nav-link {{ request()->routeIs('admin.rutas*') ? 'active' : '' }}">
                    <i class="far fa-circle nav-icon text-success"></i>
                    <p>Rutas Interprovinciales</p>
                  </a>
                </li>
                @endcan
                @can('admin.buses')
                <li class="nav-item">
                  <a href="{{ route('admin.buses.index') }}" class="nav-link {{ request()->routeIs('admin.buses*') ? 'active' : '' }}">
                    <i class="far fa-circle nav-icon text-warning"></i>
                    <p>Automoviles</p>
                  </a>
                </li>
                @endcan
              </ul>
            </li>
            @endif

            @if(auth()->user()?->can('admin.usuarios') || auth()->user()?->can('admin.roles') || auth()->user()?->can('admin.reportes.ventas'))
            <li class="nav-header text-uppercase font-weight-bold mt-2" style="color: #9ca3af; font-size: 0.75rem; letter-spacing: 0.5px;">ADMINISTRACIÓN</li>

            <!-- Usuarios -->
            @can('admin.usuarios')
            <li class="nav-item">
              <a href="{{ route('admin.usuarios.index') }}" class="nav-link {{ request()->routeIs('admin.usuarios*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-user-shield"></i>
                <p>Usuarios</p>
              </a>
            </li>
            @endcan

            <!-- Roles y Permisos -->
            @can('admin.roles')
            <li class="nav-item">
              <a href="{{ route('admin.roles.index') }}" class="nav-link {{ request()->routeIs('admin.roles*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-shield-alt"></i>
                <p>Roles y Permisos</p>
              </a>
            </li>
            @endcan

            <!-- Reportes de Ventas -->
            @can('admin.reportes.ventas')
            <li class="nav-item">
              <a href="{{ route('admin.reportes.ventas') }}" class="nav-link {{ request()->routeIs('admin.reportes*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-chart-line"></i>
                <p>Reportes de Ventas</p>
              </a>
            </li>
            @endcan
            @endif

            <!-- Botón Cerrar Sesión en Sidebar -->
            <li class="nav-item mt-3 mb-4">
              <form method="POST" action="{{ route('logout') }}" id="sidebar-logout-form">
                @csrf
                <a href="javascript:void(0)" onclick="document.getElementById('sidebar-logout-form').submit();" class="nav-link text-danger" style="background-color: rgba(220, 53, 69, 0.1); border-radius: 4px;">
                  <i class="nav-icon fas fa-sign-out-alt"></i>
                  <p class="font-weight-bold">Cerrar Sesión</p>
                </a>
              </form>
            </li>

          </ul>
        </nav>
      </div>
    </aside>
    <!-- /Sidebar -->

    <!-- 3. Contenedor de Contenido (Content Wrapper) -->
    <div class="content-wrapper">
      <div class="content pt-3 pb-4">
        <div class="container-fluid">
          @yield('content')
        </div>
      </div>
    </div>
    <!-- /Content Wrapper -->

    <!-- 4. Pie de Página (Footer) -->
    <footer class="main-footer text-sm">
      <div class="float-right d-none d-sm-inline">
        <b>Versión</b> 2.0.0
      </div>
      <strong>&copy; {{ date('Y') }} <a href="#" class="text-dark font-weight-bold">Transportes AMÉRICA</a>.</strong> Todos los derechos reservados.
    </footer>

  </div>
  <!-- ./wrapper -->

  <!-- jQuery -->
  <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
  <!-- Bootstrap 4 Bundle (incluye Popper) -->
  <script src="{{ asset('adminlte/js/bootstrap.bundle.min.js') }}"></script>
  <!-- AdminLTE 3 App -->
  <script src="{{ asset('adminlte/js/adminlte.min.js') }}"></script>

  <!-- Plugins JS -->
  <script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
  <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
  <script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>

  <!-- Configuración Global DataTables -->
  <script>
    if (window.jQuery && $.fn.dataTable) {
      $.fn.dataTable.ext.errMode = 'none';
      $.extend(true, $.fn.dataTable.defaults, {
        paging: true,
        searching: true,
        destroy: true,
        responsive: true,
        ordering: false,
        autoWidth: false,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Todos"]],
        language: {
          "decimal": "",
          "emptyTable": "No hay información disponible",
          "info": "Mostrando _START_ a _END_ de _TOTAL_ registros",
          "infoEmpty": "Mostrando 0 a 0 de 0 registros",
          "infoFiltered": "(filtrado de _MAX_ registros en total)",
          "infoPostFix": "",
          "thousands": ",",
          "lengthMenu": "Mostrar _MENU_ registros",
          "loadingRecords": "Cargando...",
          "processing": "Procesando...",
          "search": "Buscar:",
          "searchPlaceholder": "Buscar registros...",
          "zeroRecords": "No se encontraron resultados",
          "paginate": {
            "first": "Primero",
            "last": "Último",
            "next": "Siguiente",
            "previous": "Anterior"
          }
        }
      });
    }

    // Puente de compatibilidad de Modales BS5 / BS4
    if (!window.bootstrap) {
      window.bootstrap = {};
    }
    if (!window.bootstrap.Modal) {
      window.bootstrap.Modal = function(element) {
        const $el = $(element);
        return {
          show: function() { $el.modal('show'); },
          hide: function() { $el.modal('hide'); }
        };
      };
      window.bootstrap.Modal.getInstance = function(element) {
        const $el = $(element);
        return {
          show: function() { $el.modal('show'); },
          hide: function() { $el.modal('hide'); }
        };
      };
    }
    $(document).on('click', '[data-bs-dismiss="modal"]', function() {
      $(this).closest('.modal').modal('hide');
    });
    $(document).on('click', '[data-bs-toggle="modal"]', function(e) {
      e.preventDefault();
      const target = $(this).attr('data-bs-target') || $(this).attr('href');
      if (target) {
        $(target).modal('show');
      }
    });

    // Soporte universal para dropdowns (BS4 y BS5)
    $(document).on('click', '[data-bs-toggle="dropdown"], [data-toggle="dropdown"]', function(e) {
      e.preventDefault();
      e.stopPropagation();
      const $parent = $(this).closest('.dropdown, .btn-group');
      const $menu = $parent.find('.dropdown-menu').first();
      const isOpen = $menu.hasClass('show');

      // Cerrar otros dropdowns abiertos
      $('.dropdown-menu.show').not($menu).removeClass('show');
      $('.dropdown.show, .btn-group.show').not($parent).removeClass('show');

      if (!isOpen) {
        $parent.addClass('show');
        $menu.addClass('show');
      } else {
        $parent.removeClass('show');
        $menu.removeClass('show');
      }
    });

    $(document).on('click', function(e) {
      if (!$(e.target).closest('.dropdown, .btn-group').length) {
        $('.dropdown-menu.show').removeClass('show');
        $('.dropdown.show, .btn-group.show').removeClass('show');
      }
    });

    // Alertas globales de SweetAlert2 si existen mensajes de sesión
    @if(session('success'))
      Swal.fire({
        icon: 'success',
        title: '¡Operación Exitosa!',
        text: '{{ session('success') }}',
        timer: 2500,
        showConfirmButton: false
      });
    @endif

    @if(session('error'))
      Swal.fire({
        icon: 'error',
        title: '¡Error!',
        text: '{{ session('error') }}',
        confirmButtonColor: '#f97316'
      });
    @endif

    @if(isset($errors) && $errors->any())
      Swal.fire({
        icon: 'warning',
        title: 'Atención: Revise los datos',
        html: '<div style="text-align: left; padding: 5px 15px;"><ul style="margin: 0; padding-left: 20px; font-size: 0.95rem; color: #4b5563;">@foreach($errors->all() as $err)<li style="margin-bottom: 4px;">{{ $err }}</li>@endforeach</ul></div>',
        confirmButtonColor: '#f97316',
        confirmButtonText: '<i class="fas fa-check mr-1"></i> Entendido'
      });
    @endif
  </script>

  @yield('scripts')
</body>

</html>
