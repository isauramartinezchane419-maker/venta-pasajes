@extends('admin.template')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/apex-charts/apex-charts.css') }}" />
<style>
    .card-kpi {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border-radius: 0.75rem;
    }
    .card-kpi:hover {
        transform: translateY(-3px);
        box-shadow: 0 0.5rem 1.25rem rgba(0, 0, 0, 0.08) !important;
    }
    .kpi-icon-box {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    .quick-preset-btn {
        padding: 0.25rem 0.65rem;
        font-size: 0.78rem;
        font-weight: 600;
        border-radius: 20px;
    }
</style>
@endsection

@section('content')
<div class="row gy-4">

    <!-- Header / Banner de Reportes -->
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #7367f0 0%, #4b4499 100%);">
            <div class="card-body p-4 text-white d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <h4 class="text-white fw-bold mb-1">
                        <i class="ti ti-chart-bar me-2"></i>Reportes de Ventas y Recaudación
                    </h4>
                    <p class="text-white-50 mb-0">
                        Análisis detallado de pasajes emitidos, recaudación por rutas, métodos de pago y rendimiento comercial.
                    </p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('admin.reportes.ventas.pdf', request()->all()) }}" target="_blank" class="btn btn-light text-danger fw-bold shadow-xs">
                        <i class="ti ti-file-text me-1"></i> Exportar PDF
                    </a>
                    <a href="{{ route('admin.reportes.ventas.excel', request()->all()) }}" class="btn btn-success fw-bold shadow-xs">
                        <i class="ti ti-file-spreadsheet me-1"></i> Exportar Excel (CSV)
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros Avanzados -->
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-bottom py-3 d-flex align-items-center justify-content-between">
                <h6 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                    <i class="ti ti-filter text-primary me-2 fs-5"></i>Filtros de Búsqueda
                </h6>
                <div class="d-flex align-items-center gap-1 flex-wrap">
                    <span class="small text-muted me-1 d-none d-md-inline">Rango Rápido:</span>
                    <button type="button" class="btn btn-outline-primary quick-preset-btn" onclick="setPresetRange('today')">Hoy</button>
                    <button type="button" class="btn btn-outline-primary quick-preset-btn" onclick="setPresetRange('yesterday')">Ayer</button>
                    <button type="button" class="btn btn-outline-primary quick-preset-btn" onclick="setPresetRange('last7')">Últimos 7 días</button>
                    <button type="button" class="btn btn-outline-primary quick-preset-btn" onclick="setPresetRange('thisMonth')">Este Mes</button>
                    <button type="button" class="btn btn-outline-secondary quick-preset-btn" onclick="setPresetRange('all')">Ver Todo</button>
                </div>
            </div>
            <div class="card-body p-4">
                <form method="GET" action="{{ route('admin.reportes.ventas') }}" id="formFiltros">
                    <div class="row g-3">
                        <!-- Fecha Desde -->
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Fecha Inicio</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="ti ti-calendar"></i></span>
                                <input type="date" class="form-control" name="fecha_inicio" id="fecha_inicio" value="{{ request('fecha_inicio', $fechaInicio) }}">
                            </div>
                        </div>

                        <!-- Fecha Hasta -->
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Fecha Fin</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="ti ti-calendar"></i></span>
                                <input type="date" class="form-control" name="fecha_fin" id="fecha_fin" value="{{ request('fecha_fin', $fechaFin) }}">
                            </div>
                        </div>

                        <!-- Ruta -->
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Ruta</label>
                            <select class="form-select" name="ruta_id" id="ruta_id">
                                <option value="">-- Todas las Rutas --</option>
                                @foreach($rutas as $r)
                                    <option value="{{ $r->id }}" {{ request('ruta_id') == $r->id ? 'selected' : '' }}>
                                        {{ $r->origen }} ➔ {{ $r->destino }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Bus -->
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Bus / Flota</label>
                            <select class="form-select" name="bus_id" id="bus_id">
                                <option value="">-- Todos los Buses --</option>
                                @foreach($buses as $b)
                                    <option value="{{ $b->id }}" {{ request('bus_id') == $b->id ? 'selected' : '' }}>
                                        {{ $b->unidad }} ({{ $b->placa }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Vendedor / Usuario -->
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Vendedor / Usuario</label>
                            <select class="form-select" name="user_id" id="user_id">
                                <option value="">-- Todos los Vendedores --</option>
                                @foreach($usuarios as $u)
                                    <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>
                                        {{ $u->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Método de Pago -->
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Método de Pago</label>
                            <select class="form-select" name="metodo_pago" id="metodo_pago">
                                <option value="">-- Todos los Métodos --</option>
                                @foreach($metodosPago as $met)
                                    <option value="{{ $met }}" {{ request('metodo_pago') == $met ? 'selected' : '' }}>
                                        {{ $met }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Estado -->
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Estado de Venta</label>
                            <select class="form-select" name="estado" id="estado">
                                <option value="">-- Todos los Estados --</option>
                                @foreach($estados as $est)
                                    <option value="{{ $est }}" {{ request('estado') == $est ? 'selected' : '' }}>
                                        {{ $est }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="col-12 col-sm-6 col-lg-3 d-flex align-items-end gap-2">
                            <button type="submit" class="btn btn-primary flex-grow-1 shadow-xs">
                                <i class="ti ti-search me-1"></i> Filtrar
                            </button>
                            <a href="{{ route('admin.reportes.ventas') }}" class="btn btn-label-secondary" title="Limpiar Filtros">
                                <i class="ti ti-refresh"></i>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Tarjetas de Métricas KPI -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-kpi border-0 shadow-sm h-100">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted fw-semibold small text-uppercase d-block mb-1">Total Recaudado</span>
                    <h3 class="fw-bold mb-0 text-success">S/ {{ number_format($totalRecaudado, 2) }}</h3>
                    <small class="text-muted mt-1 d-block">
                        <i class="ti ti-check text-success me-1"></i>{{ $totalTransacciones }} ventas confirmadas
                    </small>
                </div>
                <div class="kpi-icon-box bg-label-success text-success">
                    <i class="ti ti-cash"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-kpi border-0 shadow-sm h-100">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted fw-semibold small text-uppercase d-block mb-1">Pasajes Vendidos</span>
                    <h3 class="fw-bold mb-0 text-primary">{{ number_format($totalPasajes) }}</h3>
                    <small class="text-muted mt-1 d-block">
                        <i class="ti ti-ticket text-primary me-1"></i>Asientos ocupados
                    </small>
                </div>
                <div class="kpi-icon-box bg-label-primary text-primary">
                    <i class="ti ti-ticket"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-kpi border-0 shadow-sm h-100">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted fw-semibold small text-uppercase d-block mb-1">Ticket Promedio</span>
                    <h3 class="fw-bold mb-0 text-info">S/ {{ number_format($ticketPromedio, 2) }}</h3>
                    <small class="text-muted mt-1 d-block">
                        <i class="ti ti-calculator text-info me-1"></i>Por pasaje emitido
                    </small>
                </div>
                <div class="kpi-icon-box bg-label-info text-info">
                    <i class="ti ti-chart-pie"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-kpi border-0 shadow-sm h-100">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted fw-semibold small text-uppercase d-block mb-1">Ventas Anuladas</span>
                    <h3 class="fw-bold mb-0 text-danger">{{ $totalAnuladas }}</h3>
                    <small class="text-muted mt-1 d-block">
                        <i class="ti ti-alert-circle text-danger me-1"></i>S/ {{ number_format($montoAnulado, 2) }} anulado
                    </small>
                </div>
                <div class="kpi-icon-box bg-label-danger text-danger">
                    <i class="ti ti-x"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráficos Estadísticos -->
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-bottom py-3 d-flex align-items-center justify-content-between">
                <h6 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                    <i class="ti ti-chart-line text-primary me-2 fs-5"></i>Evolución de Recaudación por Fecha
                </h6>
                <span class="badge bg-label-primary fw-bold">En Soles (S/)</span>
            </div>
            <div class="card-body p-4">
                <div id="chartEvolucionVentas" style="min-height: 290px;"></div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-bottom py-3 d-flex align-items-center justify-content-between">
                <h6 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                    <i class="ti ti-credit-card text-success me-2 fs-5"></i>Métodos de Pago
                </h6>
                <span class="badge bg-label-success fw-bold">Distribución</span>
            </div>
            <div class="card-body p-4 d-flex align-items-center justify-content-center">
                <div id="chartMetodosPago" style="width: 100%; min-height: 290px;"></div>
            </div>
        </div>
    </div>

    <!-- Tabla Detallada de Ventas Filtradas -->
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-bottom py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <h5 class="card-title mb-0 fw-bold text-dark">
                        <i class="ti ti-list text-primary me-2"></i>Detalle de Transacciones Registradas
                    </h5>
                    <small class="text-muted">Mostrando {{ $ventas->count() }} operaciones según los filtros seleccionados.</small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-label-primary px-3 py-2 fs-6">
                        Recaudación: S/ {{ number_format($totalRecaudado, 2) }}
                    </span>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="tablaReporteVentas" class="table table-hover align-middle mb-0" style="width:100%;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4"># Venta</th>
                                <th>Fecha / Hora</th>
                                <th>Pasajero</th>
                                <th>Ruta</th>
                                <th>Bus / Salida</th>
                                <th class="text-center">Asiento(s)</th>
                                <th>Método Pago</th>
                                <th>Vendedor</th>
                                <th class="text-end">Monto Total</th>
                                <th class="text-center">Estado</th>
                                <th width="12%" class="text-center pe-4">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ventas as $v)
                            <tr>
                                <td class="ps-4 fw-bold">
                                    <span class="badge bg-label-primary fw-bold fs-7">#{{ $v->codigo }}</span>
                                </td>
                                <td>
                                    <span class="fw-semibold text-dark d-block" style="font-size: 13px;">
                                        {{ \Carbon\Carbon::parse($v->created_at)->format('d/m/Y') }}
                                    </span>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($v->created_at)->format('h:i A') }}</small>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark" style="font-size: 13.5px;">{{ $v->nombre_pasajero }}</div>
                                    <small class="text-muted"><i class="ti ti-id me-1"></i>DNI: {{ $v->dni_pasajero }}</small>
                                </td>
                                <td>
                                    @if($v->salida && $v->salida->ruta)
                                        <span class="fw-bold text-dark d-block">{{ $v->salida->ruta->origen }} ➔ {{ $v->salida->ruta->destino }}</span>
                                    @else
                                        <span class="fw-bold text-dark d-block">{{ $v->salida->ruta_nombre ?? 'N/A' }}</span>
                                    @endif
                                    <small class="text-muted">
                                        {{ $v->salida && $v->salida->fecha ? \Carbon\Carbon::parse($v->salida->fecha)->format('d/m/Y') : '' }}
                                        {{ $v->salida->hora_salida ?? '' }}
                                    </small>
                                </td>
                                <td>
                                    @if($v->salida && $v->salida->bus)
                                        <span class="fw-semibold text-secondary d-block">{{ $v->salida->bus->unidad }}</span>
                                        <small class="text-muted">{{ $v->salida->bus->placa }}</small>
                                    @else
                                        <span class="fw-semibold text-secondary d-block">{{ $v->salida->bus_nombre ?? 'N/A' }}</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @foreach($v->boletos as $b)
                                        <span class="badge bg-label-dark fw-bold me-1">{{ $b->asiento }}</span>
                                    @endforeach
                                </td>
                                <td>
                                    @if($v->metodo_pago == 'Efectivo')
                                        <span class="badge bg-label-success"><i class="ti ti-cash me-1"></i>Efectivo</span>
                                    @elseif(in_array($v->metodo_pago, ['Yape', 'Plin']))
                                        <span class="badge" style="background-color: #6f42c1; color: #fff;"><i class="ti ti-device-mobile me-1"></i>{{ $v->metodo_pago }}</span>
                                    @else
                                        <span class="badge bg-label-info"><i class="ti ti-credit-card me-1"></i>{{ $v->metodo_pago }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="small fw-semibold text-secondary">{{ $v->user?->name ?? 'Admin' }}</span>
                                </td>
                                <td class="text-end fw-bold {{ $v->estado == 'Anulado' ? 'text-decoration-line-through text-muted' : 'text-success' }}" style="font-size: 14.5px;">
                                    S/ {{ number_format($v->total, 2) }}
                                </td>
                                <td class="text-center">
                                    @if($v->estado == 'Confirmado')
                                        <span class="badge bg-success">Confirmado</span>
                                    @elseif($v->estado == 'Reservado')
                                        <span class="badge bg-warning text-dark">Reservado</span>
                                    @else
                                        <span class="badge bg-danger">Anulado</span>
                                    @endif
                                </td>
                                <td class="text-center pe-4">
                                    <div class="btn-group btn-group-actions btn-group-sm" role="group" aria-label="Acciones">
                                        {{-- BOTÓN VER DETALLE --}}
                                        <button type="button" class="btn btn-info text-white" data-bs-toggle="modal" data-bs-target="#modalVerVenta{{ $v->id }}" title="Ver Detalles">
                                            <i class="fas fa-eye"></i>
                                        </button>

                                        {{-- BOTÓN REIMPRIMIR TICKET --}}
                                        <a href="{{ route('admin.ventas.ticket', $v->id) }}" target="_blank" class="btn btn-success text-white" title="Imprimir Ticket Térmico">
                                            <i class="fas fa-print"></i>
                                        </a>
                                    </div>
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

{{-- MODALES DE DETALLE DE CADA VENTA --}}
@foreach($ventas as $v)
<div class="modal fade" id="modalVerVenta{{ $v->id }}" tabindex="-1" aria-labelledby="modalVerVentaLabel{{ $v->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom bg-white py-3 px-4">
                <div class="d-flex align-items-center">
                    <div class="p-2 rounded me-2" style="background-color: #e8e7fd; color: #7367f0;">
                        <i class="ti ti-ticket fs-5"></i>
                    </div>
                    <h5 class="modal-title fw-bold m-0" style="color: #4b465c;" id="modalVerVentaLabel{{ $v->id }}">
                        Detalle de Operación: #{{ $v->codigo }}
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px;">Pasajero</small>
                        <span class="fw-bold fs-6 text-dark">{{ $v->nombre_pasajero }}</span>
                        <div class="small text-muted mt-1"><i class="ti ti-id me-1"></i>DNI / Documento: {{ $v->dni_pasajero }}</div>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px;">Ruta de Viaje</small>
                        <span class="fw-bold fs-6" style="color: #7367f0;">
                            {{ $v->salida && $v->salida->ruta ? ($v->salida->ruta->origen . ' ➔ ' . $v->salida->ruta->destino) : ($v->salida->ruta_nombre ?? 'N/A') }}
                        </span>
                        <div class="small text-muted mt-1">
                            Salida: {{ $v->salida && $v->salida->fecha ? \Carbon\Carbon::parse($v->salida->fecha)->format('d/m/Y') : '' }} - {{ $v->salida->hora_salida ?? '' }}
                        </div>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px;">Bus Asignado</small>
                        <span class="fw-semibold text-secondary">
                            {{ $v->salida && $v->salida->bus ? ($v->salida->bus->unidad . ' (' . $v->salida->bus->placa . ')') : ($v->salida->bus_nombre ?? 'N/A') }}
                        </span>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px;">Asiento(s)</small>
                        <div>
                            @foreach($v->boletos as $b)
                                <span class="badge bg-primary fs-6 me-1">Asiento {{ $b->asiento }}</span>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px;">Método de Pago</small>
                        <span class="badge bg-label-info fs-6">{{ $v->metodo_pago }}</span>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px;">Fecha de Emisión</small>
                        <span class="text-dark fw-semibold">{{ \Carbon\Carbon::parse($v->created_at)->format('d/m/Y h:i A') }}</span>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px;">Vendedor</small>
                        <span class="text-dark fw-semibold">{{ $v->user?->name ?? 'Administrador' }}</span>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 11px;">Estado</small>
                        <span class="badge {{ $v->estado == 'Confirmado' ? 'bg-success' : ($v->estado == 'Reservado' ? 'bg-warning' : 'bg-danger') }}">
                            {{ $v->estado }}
                        </span>
                    </div>
                    <div class="col-12 border-top pt-3 text-end">
                        <span class="text-muted me-2">Monto Total Cobrado:</span>
                        <span class="fw-bold fs-4 text-success">S/ {{ number_format($v->total, 2) }}</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top bg-light py-2 px-4 d-flex justify-content-between">
                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cerrar</button>
                <a href="{{ route('admin.ventas.ticket', $v->id) }}" target="_blank" class="btn btn-primary fw-bold">
                    <i class="ti ti-printer me-1"></i> Imprimir Ticket Térmico (80mm)
                </a>
            </div>
        </div>
    </div>
</div>
@endforeach

@endsection

@section('scripts')
<script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
<script>
    /**
     * ============================================================================
     * [GUÍA DE SCRIPTS]: REPORTES Y ANALÍTICA DE VENTAS
     * ============================================================================
     * 1. Presets de fecha: Atajos rápidos (Hoy, Ayer, Últimos 7 días, Este mes).
     * 2. DataTables: Paginación y búsqueda interactiva del histórico financiero.
     * 3. ApexCharts: Gráficos interactivos de barra (por rutas) y donut (métodos de pago).
     */

    // 1. Atajos de rango de fechas rápido (envía el formulario automáticamente)
    function setPresetRange(preset) {
        const now = new Date();
        const formatDate = (date) => {
            const y = date.getFullYear();
            const m = String(date.getMonth() + 1).padStart(2, '0');
            const d = String(date.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        };

        let start = new Date();
        let end = new Date();

        if (preset === 'today') {
            start = now;
            end = now;
        } else if (preset === 'yesterday') {
            start.setDate(now.getDate() - 1);
            end.setDate(now.getDate() - 1);
        } else if (preset === 'last7') {
            start.setDate(now.getDate() - 6);
            end = now;
        } else if (preset === 'thisMonth') {
            start = new Date(now.getFullYear(), now.getMonth(), 1);
            end = now;
        } else if (preset === 'all') {
            $('#fecha_inicio').val('');
            $('#fecha_fin').val('');
            $('#formFiltros').submit();
            return;
        }

        $('#fecha_inicio').val(formatDate(start));
        $('#fecha_fin').val(formatDate(end));
        $('#formFiltros').submit();
    }

    $(document).ready(function () {
        // 2. DataTables para listado de transacciones
        if ($('#tablaReporteVentas').length) {
            $('#tablaReporteVentas').DataTable({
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
                    "searchPlaceholder": "Buscar venta...",
                    "zeroRecords": "Sin resultados encontrados",
                    "paginate": {
                        "first": "Primero",
                        "last": "Ultimo",
                        "next": "Siguiente",
                        "previous": "Anterior"
                    }
                },
                columnDefs  : [
                    { orderable: false, targets: 10 }
                ]
            });
        }

        // 3. Gráfico 1: Evolución de Ventas por Fecha (Área ApexCharts)
        const fechasData = @json($chartFechas);
        const montosData = @json($chartMontos);

        const optionsEvolucion = {
            series: [{
                name: 'Recaudación (S/)',
                data: montosData.length ? montosData : [0]
            }],
            chart: {
                height: 290,
                type: 'area',
                toolbar: { show: false },
                zoom: { enabled: false }
            },
            colors: ['#7367f0'],
            dataLabels: { enabled: false },
            stroke: {
                curve: 'smooth',
                width: 3
            },
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.5,
                    opacityTo: 0.05,
                    stops: [0, 95, 100]
                }
            },
            xaxis: {
                categories: fechasData.length ? fechasData : ['Sin datos'],
                labels: {
                    style: { colors: '#a1acb8', fontSize: '12px' }
                }
            },
            yaxis: {
                labels: {
                    formatter: function (value) {
                        return 'S/ ' + value.toFixed(2);
                    },
                    style: { colors: '#a1acb8', fontSize: '12px' }
                }
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return 'S/ ' + val.toFixed(2);
                    }
                }
            },
            grid: {
                borderColor: '#f1f1f1',
                strokeDashArray: 4
            }
        };

        const chartEvolucion = new ApexCharts(document.querySelector("#chartEvolucionVentas"), optionsEvolucion);
        chartEvolucion.render();

        // 4. Gráfico 2: Métodos de Pago (Donut ApexCharts)
        const metodosLabels = @json($chartMetodosLabels);
        const metodosSeries = @json($chartMetodosSeries);

        const optionsMetodos = {
            series: metodosSeries.length ? metodosSeries : [1],
            labels: metodosLabels.length ? metodosLabels : ['Sin registros'],
            chart: {
                type: 'donut',
                height: 290
            },
            colors: ['#28c76f', '#7367f0', '#00cfe8', '#ff9f43', '#ea5455', '#a8aaae'],
            legend: {
                position: 'bottom',
                fontSize: '12px',
                labels: { colors: '#5d596c' }
            },
            dataLabels: {
                enabled: true,
                formatter: function (val) {
                    return val.toFixed(1) + "%";
                }
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: '65%',
                        labels: {
                            show: true,
                            name: { fontSize: '13px', color: '#a1acb8' },
                            value: {
                                fontSize: '18px',
                                fontWeight: 700,
                                color: '#5d596c',
                                formatter: function (val) {
                                    return 'S/ ' + parseFloat(val).toFixed(2);
                                }
                            },
                            total: {
                                show: true,
                                label: 'Total',
                                color: '#a1acb8',
                                fontSize: '13px',
                                formatter: function (w) {
                                    const total = w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                    return 'S/ ' + total.toFixed(2);
                                }
                            }
                        }
                    }
                }
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return 'S/ ' + val.toFixed(2);
                    }
                }
            }
        };

        const chartMetodos = new ApexCharts(document.querySelector("#chartMetodosPago"), optionsMetodos);
        chartMetodos.render();
    });
</script>
@endsection

