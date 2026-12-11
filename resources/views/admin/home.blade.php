@extends("admin.template")

{{--
  ============================================================================
  [GUÍA DE VISTA]: DASHBOARD PRINCIPAL (HOME)
  ============================================================================
  Muestra el estado en tiempo real del sistema de Transportes AMÉRICA:
  1. Banner superior de bienvenida y acceso rápido a venta de pasajes.
  2. 4 Cajas de métricas: Recaudación de hoy, boletos vendidos, rutas y flota.
  3. Tabla de las 5 ventas más recientes con enlace de impresión térmica directa.
  4. Panel lateral de accesos rápidos a los módulos más frecuentados.
--}}

@section("content")
<div class="row">
    <!-- Banner de Bienvenida -->
    <div class="col-12 mb-3">
        <div class="card card-outline card-primary shadow-sm mb-0">
            <div class="card-body p-3 d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                <div>
                    <h4 class="font-weight-bold text-dark mb-1">
                        <i class="fas fa-bus text-orange mr-2" style="color: #f97316;"></i>¡Bienvenido a Transportes AMÉRICA!
                    </h4>
                    <p class="text-muted mb-0">
                        Panel de control principal. Gestiona la venta de pasajes, flota de buses, rutas interprovinciales y salidas en tiempo real.
                    </p>
                </div>
                <div class="mt-2 mt-md-0">
                    <a href="{{ route("admin.ventas") }}" class="btn btn-warning font-weight-bold text-dark px-3 py-2 shadow-sm" style="background-color: #f97316; border-color: #f97316; color: #fff !important;">
                        <i class="fas fa-ticket-alt mr-1"></i> Ir a Venta de Pasajes
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- 4 Cajas Estadísticas Clásicas de AdminLTE (Small Boxes) -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info shadow-sm">
            <div class="inner">
                <h3>S/ {{ number_format($ventasHoyTotal, 2) }}</h3>
                <p>Ventas de Hoy</p>
            </div>
            <div class="icon">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <a href="{{ route('admin.ventas.listado') }}" class="small-box-footer">
                Ver detalle <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-success shadow-sm">
            <div class="inner">
                <h3>{{ $pasajesVendidos }}</h3>
                <p>Pasajes Vendidos</p>
            </div>
            <div class="icon">
                <i class="fas fa-ticket-alt"></i>
            </div>
            <a href="{{ route('admin.ventas.listado') }}" class="small-box-footer">
                Ver boletos <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning shadow-sm">
            <div class="inner">
                <h3>{{ $rutasActivasCount }}</h3>
                <p>Rutas Activas</p>
            </div>
            <div class="icon">
                <i class="fas fa-route"></i>
            </div>
            <a href="{{ route('admin.rutas.index') }}" class="small-box-footer">
                Ver rutas <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger shadow-sm">
            <div class="inner">
                <h3>{{ $busesOperativosCount }} <sup style="font-size: 16px;">/ {{ $totalBuses }}</sup></h3>
                <p>Flota Operativa</p>
            </div>
            <div class="icon">
                <i class="fas fa-bus"></i>
            </div>
            <a href="{{ route('admin.buses.index') }}" class="small-box-footer">
                Ver flota <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Tabla de Últimas Ventas Emitidas -->
    <div class="col-lg-8">
        <div class="card card-outline card-primary shadow-sm h-100">
            <div class="card-header border-0 py-2 d-flex align-items-center justify-content-between">
                <h3 class="card-title font-weight-bold text-dark">
                    <i class="fas fa-history text-primary mr-2"></i>Últimas Ventas Emitidas
                </h3>
                <div class="card-tools">
                    <a href="{{ route("admin.ventas.listado") }}" class="btn btn-tool text-primary font-weight-bold">
                        <i class="fas fa-list-alt mr-1"></i> Ver Todas
                    </a>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>Boleto</th>
                            <th>Pasajero</th>
                            <th>Ruta</th>
                            <th>Asiento</th>
                            <th>Monto</th>
                            <th>Estado</th>
                            <th class="text-center">Ticket</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ultimasVentas as $v)
                        <tr>
                            <td><span class="font-weight-bold text-primary">#{{ $v->codigo }}</span></td>
                            <td>
                                <div class="font-weight-bold text-dark">{{ $v->nombre_pasajero }}</div>
                                <small class="text-muted">DNI: {{ $v->dni_pasajero }}</small>
                            </td>
                            <td>
                                {{ $v->salida && $v->salida->ruta ? ($v->salida->ruta->origen . ' ➔ ' . $v->salida->ruta->destino) : ($v->salida->ruta_nombre ?? 'N/A') }}
                            </td>
                            <td>
                                @foreach($v->boletos as $b)
                                    <span class="badge badge-primary px-2 py-1">{{ $b->asiento }}</span>
                                @endforeach
                            </td>
                            <td class="font-weight-bold text-success">S/ {{ number_format($v->total, 2) }}</td>
                            <td>
                                @if($v->estado == 'Confirmado')
                                    <span class="badge badge-success px-2 py-1">Confirmado</span>
                                @elseif($v->estado == 'Reservado')
                                    <span class="badge badge-warning text-dark px-2 py-1">Reservado</span>
                                @else
                                    <span class="badge badge-danger px-2 py-1">Anulado</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.ventas.ticket', $v->id) }}" target="_blank" class="btn btn-sm btn-info" title="Imprimir Ticket Térmico">
                                    <i class="fas fa-print"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="fas fa-receipt fa-2x d-block mb-1 text-secondary"></i>
                                No hay ventas emitidas todavía.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Panel Lateral: Accesos Rápidos -->
    <div class="col-lg-4 mt-3 mt-lg-0">
        <div class="card card-outline card-secondary shadow-sm h-100">
            <div class="card-header border-0 py-2">
                <h3 class="card-title font-weight-bold text-dark">
                    <i class="fas fa-th-large text-secondary mr-2"></i>Accesos Rápidos
                </h3>
            </div>
            <div class="card-body p-2 d-flex flex-column justify-content-around">
                
                <a href="{{ route("admin.ventas") }}" class="d-flex align-items-center p-3 mb-2 rounded bg-light border text-decoration-none text-dark shadow-xs" style="transition: all 0.2s;">
                    <div class="mr-3 bg-primary text-white rounded d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; font-size: 1.25rem;">
                        <i class="fas fa-ticket-alt"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 font-weight-bold">Venta de Pasajes</h6>
                        <small class="text-muted">Croquis interactivo y emisión</small>
                    </div>
                    <i class="fas fa-chevron-right ml-auto text-muted"></i>
                </a>

                <a href="{{ route("admin.salidas.index") }}" class="d-flex align-items-center p-3 mb-2 rounded bg-light border text-decoration-none text-dark shadow-xs" style="transition: all 0.2s;">
                    <div class="mr-3 bg-info text-white rounded d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; font-size: 1.25rem;">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 font-weight-bold">Salidas Programadas</h6>
                        <small class="text-muted">Horarios y asignación de buses</small>
                    </div>
                    <i class="fas fa-chevron-right ml-auto text-muted"></i>
                </a>

                <a href="{{ route("admin.rutas.index") }}" class="d-flex align-items-center p-3 mb-2 rounded bg-light border text-decoration-none text-dark shadow-xs" style="transition: all 0.2s;">
                    <div class="mr-3 bg-success text-white rounded d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; font-size: 1.25rem;">
                        <i class="fas fa-route"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 font-weight-bold">Rutas Interprovinciales</h6>
                        <small class="text-muted">Tarifas, origen y destino</small>
                    </div>
                    <i class="fas fa-chevron-right ml-auto text-muted"></i>
                </a>

                <a href="{{ route("admin.buses.index") }}" class="d-flex align-items-center p-3 mb-2 rounded bg-light border text-decoration-none text-dark shadow-xs" style="transition: all 0.2s;">
                    <div class="mr-3 bg-warning text-dark rounded d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; font-size: 1.25rem;">
                        <i class="fas fa-bus"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 font-weight-bold">Flota de Buses</h6>
                        <small class="text-muted">Capacidades y distribución de pisos</small>
                    </div>
                    <i class="fas fa-chevron-right ml-auto text-muted"></i>
                </a>

                <a href="{{ route("admin.reportes.ventas") }}" class="d-flex align-items-center p-3 rounded bg-light border text-decoration-none text-dark shadow-xs" style="transition: all 0.2s;">
                    <div class="mr-3 bg-danger text-white rounded d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; font-size: 1.25rem;">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 font-weight-bold">Reportes de Ventas</h6>
                        <small class="text-muted">Filtros, totales y exportación PDF</small>
                    </div>
                    <i class="fas fa-chevron-right ml-auto text-muted"></i>
                </a>

            </div>
        </div>
    </div>
</div>
@endsection
