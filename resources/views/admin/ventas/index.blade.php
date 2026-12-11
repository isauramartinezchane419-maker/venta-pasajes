@extends("admin.template")

@section("content")
<div class="row gy-4">

    <!-- Notificaciones de éxito o error -->
    @if(session('success'))
    <div class="col-12">
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center justify-content-between flex-wrap gap-2" role="alert">
            <div class="d-flex align-items-center">
                <i class="ti ti-circle-check fs-4 me-2"></i>
                <div class="fw-semibold">{{ session('success') }}</div>
            </div>
            <div class="d-flex align-items-center gap-2">
                @if(session('venta_id'))
                <button type="button" onclick="generarEImprimirComprobante('{{ route('admin.ventas.ticket', session('venta_id')) }}')" class="btn btn-sm btn-dark fw-bold shadow-xs">
                    <i class="ti ti-printer me-1"></i> Imprimir Comprobante (80mm)
                </button>
                @endif
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="col-12">
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="ti ti-alert-triangle fs-4 me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
    @endif

    <!-- Header banner -->
    <div class="col-12">
        <div class="card bg-primary text-white shadow-none" style="background: linear-gradient(135deg, #7367f0 0%, #655bd3 100%);">
            <div class="card-body p-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <h4 class="card-title text-white fw-bold mb-1"><i class="ti ti-ticket me-2"></i>Módulo de Venta de Pasajes</h4>
                    <p class="card-text mb-0 text-white-50">Selección interactiva de asientos y emisión rápida de boletos de viaje.</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    @if($salidaSeleccionada)
                    <span class="badge bg-white text-primary fw-bold px-3 py-2 fs-6 shadow-sm">
                        <i class="ti ti-bus me-1"></i> {{ $salidaSeleccionada->bus ? ($salidaSeleccionada->bus->unidad . ' - ' . $salidaSeleccionada->bus->placa) : ($salidaSeleccionada->bus_nombre ?? 'Bus Asignado') }}
                    </span>
                    @endif
                    <a href="{{ route('admin.ventas.listado') }}" class="btn btn-outline-light fw-bold px-3 py-2 shadow-sm">
                        <i class="ti ti-list-details me-1"></i> Ver Listado de Ventas
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Barra de Selección de Salida Programada -->
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-3">
                <div class="row align-items-center gy-2">
                    <div class="col-lg-4 col-md-5">
                        <label for="select-salida" class="fw-bold text-dark d-flex align-items-center gap-2 mb-0">
                            <i class="ti ti-calendar-time fs-4 text-primary"></i>
                            <span>Seleccionar Salida Programada:</span>
                        </label>
                    </div>
                    <div class="col-lg-8 col-md-7">
                        @if($salidas->isNotEmpty())
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-primary"><i class="ti ti-bus"></i></span>
                            <select id="select-salida" class="form-select form-select-lg fw-semibold" onchange="window.location.href='{{ route('admin.ventas') }}?salida_id=' + this.value">
                                @foreach($salidas as $s)
                                    <option value="{{ $s->id }}" {{ $salidaSeleccionada && $salidaSeleccionada->id == $s->id ? 'selected' : '' }}>
                                        [{{ $s->codigo }}] {{ $s->ruta ? ($s->ruta->origen . ' ➔ ' . $s->ruta->destino) : ($s->ruta_nombre ?? 'Ruta') }} - {{ $s->hora_salida }} ({{ $s->estado }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @else
                        <div class="alert alert-warning mb-0 py-2">
                            <i class="ti ti-alert-circle me-1"></i> No hay salidas programadas activas. 
                            <a href="{{ route('admin.salidas.create') }}" class="fw-bold alert-link">Crear una nueva salida aquí</a>.
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenido Principal: Mapa de Asientos y Formulario de Venta -->
    <div class="col-12">
        @if($salidaSeleccionada)
        <div class="row gy-4">
            <!-- Mapa de Asientos -->
            <div class="col-xl-8 col-lg-7">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header border-bottom d-flex align-items-center justify-content-between py-3">
                        <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center gap-2">
                            <i class="fas fa-bus text-primary mr-1"></i>
                            <span>Mapa de Asientos (32 Asientos &bull; Regular 2+2)</span>
                        </h5>
                        <span class="badge bg-label-primary px-3 py-2 fw-semibold fs-7">
                            <i class="fas fa-tag mr-1"></i> Tarifa: S/ {{ number_format($salidaSeleccionada->precio, 2) }}
                        </span>
                    </div>
                    
                    <div class="card-body py-4">
                        <!-- Leyenda de Estados de Asientos y Finalizar Venta -->
                        <div class="d-flex flex-wrap align-items-center justify-content-center gap-3 mb-4 p-3 rounded-3 shadow-xs" style="background-color: #f8fafc; border: 1.5px dashed #cbd5e1;">
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:16px; height:16px; border-radius:4px; background:#ffffff; border:2px solid #7367f0;"></div>
                                <span class="fw-semibold fs-7 text-dark">Disponible</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:16px; height:16px; border-radius:4px; background:#7367f0; border:2px solid #655bd3;"></div>
                                <span class="fw-semibold fs-7 text-primary">Seleccionado</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:16px; height:16px; border-radius:4px; background:#ea5455; border:2px solid #dc2626;"></div>
                                <span class="fw-semibold fs-7 text-danger">Ocupado / Vendido</span>
                            </div>

                            <!-- Botón Finalizar Venta en esa posición exacta -->
                            <div class="d-flex align-items-center pl-3 border-left">
                                @if($salidaSeleccionada->estado == 'Finalizado')
                                    <span class="badge badge-secondary py-2 px-3 font-weight-bold mr-2" style="font-size: 0.82rem;">
                                        <i class="fas fa-lock mr-1"></i> Venta Finalizada
                                    </span>
                                    <button type="button" class="btn btn-sm btn-outline-warning font-weight-bold btn-reabrir-salida" 
                                        data-salida-id="{{ $salidaSeleccionada->id }}" 
                                        data-codigo="{{ $salidaSeleccionada->codigo }}" 
                                        title="Reabrir venta de pasajes para esta salida">
                                        <i class="fas fa-undo-alt mr-1"></i> Reabrir
                                    </button>
                                @else
                                    <button type="button" class="btn btn-success btn-sm font-weight-bold px-3 py-1 shadow-sm btn-finalizar-venta" 
                                        data-salida-id="{{ $salidaSeleccionada->id }}" 
                                        data-pasajeros="{{ count($asientosOcupados ?? []) }}"
                                        data-codigo="{{ $salidaSeleccionada->codigo }}"
                                        title="Finalizar venta y despachar salida">
                                        <i class="fas fa-check-circle mr-1"></i> Finalizar Venta
                                    </button>
                                @endif
                            </div>
                        </div>

                        <!-- Grilla del Bus -->
                        <div class="bus-outer-card p-3 border rounded-4 bg-light shadow-sm">
                            <div class="d-flex align-items-stretch gap-3 overflow-auto py-2">
                                
                                <!-- Cabina -->
                                <div class="d-flex flex-column justify-content-center align-items-center bg-white border rounded-4 px-3 py-4 text-muted shadow-xs" style="min-width: 65px; border-radius: 20px !important;">
                                    <div class="avatar avatar-md rounded-circle bg-label-primary mb-2 d-flex align-items-center justify-content-center">
                                        <i class="ti ti-steering-wheel fs-3 text-primary"></i>
                                    </div>
                                    <span class="fs-8 fw-bold text-uppercase text-muted tracking-wider" style="writing-mode: vertical-rl; transform: rotate(180deg);">CABINA</span>
                                </div>

                                <!-- Filas de Asientos -->
                                <div class="bus-rows-container flex-grow-1 d-flex flex-column gap-2 justify-content-center">
                                    
                                    <!-- Fila 1 -->
                                    @if(isset($filas["fila_1"]))
                                    <div class="d-flex gap-2">
                                        @foreach($filas["fila_1"] as $asiento)
                                            <div class="seat-card-item {{ $asiento["estado"] }}" data-seat="{{ $asiento["numero"] }}" data-precio="{{ $asiento["precio"] }}" title="Asiento {{ $asiento["numero"] }} - {{ ucfirst($asiento["estado"]) }}">
                                                <i class="ti ti-armchair seat-icon"></i>
                                                <span class="seat-number">{{ $asiento["numero"] }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                    @endif

                                    <!-- Fila 2 -->
                                    @if(isset($filas["fila_2"]))
                                    <div class="d-flex gap-2 mb-2">
                                        @foreach($filas["fila_2"] as $asiento)
                                            <div class="seat-card-item {{ $asiento["estado"] }}" data-seat="{{ $asiento["numero"] }}" data-precio="{{ $asiento["precio"] }}" title="Asiento {{ $asiento["numero"] }} - {{ ucfirst($asiento["estado"]) }}">
                                                <i class="ti ti-armchair seat-icon"></i>
                                                <span class="seat-number">{{ $asiento["numero"] }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                    @endif

                                    <!-- Pasillo Central -->
                                    <div class="bus-aisle-strip d-flex align-items-center justify-content-center my-1 rounded-2" style="height: 24px; background-color: #e2e8f0; border: 1px dashed #cbd5e1;">
                                        <small class="text-uppercase fw-bold text-muted" style="letter-spacing: 3px; font-size: 0.65rem;">PASILLO CENTRAL</small>
                                    </div>

                                    <!-- Fila 3 -->
                                    @if(isset($filas["fila_3"]))
                                    <div class="d-flex gap-2 mt-2">
                                        @foreach($filas["fila_3"] as $asiento)
                                            <div class="seat-card-item {{ $asiento["estado"] }}" data-seat="{{ $asiento["numero"] }}" data-precio="{{ $asiento["precio"] }}" title="Asiento {{ $asiento["numero"] }} - {{ ucfirst($asiento["estado"]) }}">
                                                <i class="ti ti-armchair seat-icon"></i>
                                                <span class="seat-number">{{ $asiento["numero"] }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                    @endif

                                    <!-- Fila 4 -->
                                    @if(isset($filas["fila_4"]))
                                    <div class="d-flex gap-2">
                                        @foreach($filas["fila_4"] as $asiento)
                                            <div class="seat-card-item {{ $asiento["estado"] }}" data-seat="{{ $asiento["numero"] }}" data-precio="{{ $asiento["precio"] }}" title="Asiento {{ $asiento["numero"] }} - {{ ucfirst($asiento["estado"]) }}">
                                                <i class="ti ti-armchair seat-icon"></i>
                                                <span class="seat-number">{{ $asiento["numero"] }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                    @endif

                                </div>

                                <!-- SS.HH. -->
                                <div class="d-flex flex-column justify-content-center align-items-center bg-white border rounded-4 p-2 text-muted shadow-xs ms-2" style="min-width: 58px;">
                                    <i class="ti ti-toilet fs-3 text-info mb-1"></i>
                                    <span class="fs-8 fw-bold">SS.HH.</span>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Panel de Registro de Pasajero y Venta -->
            <div class="col-xl-4 col-lg-5">
                <form method="POST" action="{{ route("admin.ventas.store") }}" id="form-venta-pasaje">
                    @csrf
                    <input type="hidden" name="salida_id" value="{{ $salidaSeleccionada->id }}">
                    <input type="hidden" name="asientos" id="input-selected-seats" value="">

                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header border-bottom py-3">
                            <h5 class="card-title mb-0 fw-bold text-dark">
                                <i class="ti ti-receipt me-2 text-primary"></i>Resumen de Pasajes
                            </h5>
                        </div>
                        
                        <div class="card-body py-4 d-flex flex-column justify-content-between">
                            <div>
                                <!-- Datos dinámicos de la salida seleccionada -->
                                <div class="mb-4 bg-light p-3 rounded-3 border">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">Ruta:</span>
                                        <span class="fw-bold text-dark">{{ $salidaSeleccionada->ruta ? ($salidaSeleccionada->ruta->origen . ' ➔ ' . $salidaSeleccionada->ruta->destino) : ($salidaSeleccionada->ruta_nombre ?? 'N/A') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">Fecha y Hora:</span>
                                        <span class="fw-bold text-dark">{{ date('d/m/Y', strtotime($salidaSeleccionada->fecha)) }} - {{ $salidaSeleccionada->hora_salida }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">Empresa / Bus:</span>
                                        <span class="fw-bold text-primary">{{ $salidaSeleccionada->bus ? ($salidaSeleccionada->bus->unidad . ' (' . $salidaSeleccionada->bus->placa . ')') : ($salidaSeleccionada->bus_nombre ?? 'N/A') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Precio por Asiento:</span>
                                        <span class="fw-bold text-success">S/ {{ number_format($salidaSeleccionada->precio, 2) }}</span>
                                    </div>
                                </div>

                                <!-- Asiento seleccionado dinámicamente -->
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Asiento Seleccionado:</label>
                                    <div id="selected-seats-list" class="d-flex gap-2 flex-wrap min-height-40">
                                        <span class="badge bg-label-secondary text-muted">Ningún asiento seleccionado</span>
                                    </div>
                                </div>

                                <!-- Búsqueda y Registro de Pasajero -->
                                <div class="mb-3">
                                    <label for="dni_pasajero" class="form-label fw-bold">DNI / Documento Pasajero</label>
                                    <div class="input-group">
                                        <input type="text"
                                            id="dni_pasajero"
                                            name="dni_pasajero"
                                            class="form-control form-control-lg"
                                            placeholder="Ingrese DNI de 8 dígitos"
                                            required
                                            maxlength="8"
                                            minlength="8"
                                            inputmode="numeric"
                                            pattern="[0-9]{8}"
                                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 8)" />
                                        <button class="btn btn-outline-primary" type="button" id="btn-buscar-dni" title="Buscar en Clientes">
                                            <i class="ti ti-search"></i>
                                        </button>
                                    </div>
                                    <small id="dni-feedback" class="text-muted"></small>
                                </div>

                                <div class="mb-3">
                                    <label for="nombre_pasajero" class="form-label fw-bold">Nombres y Apellidos</label>
                                    <input type="text" id="nombre_pasajero" name="nombre_pasajero" class="form-control form-control-lg" placeholder="Nombres completos del pasajero" required />
                                </div>

                                <div class="mb-3">
                                    <label for="metodo_pago" class="form-label fw-bold">Método de Pago</label>
                                    <select id="metodo_pago" name="metodo_pago" class="form-select form-select-lg">
                                        <option value="Efectivo">Efectivo</option>
                                        <option value="Tarjeta">Tarjeta de Crédito / Débito</option>
                                        <option value="Yape">Yape</option>
                                        <option value="Plin">Plin</option>
                                        <option value="Transferencia">Transferencia Bancaria</option>
                                    </select>
                                </div>
                            </div>

                            <div class="pt-3 border-top">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="fs-5 fw-bold">TOTAL A PAGAR:</span>
                                    <span id="total-amount" class="fs-3 fw-bold text-primary">S/ 0.00</span>
                                </div>

                                @if($salidaSeleccionada->estado == 'Finalizado')
                                    <div class="alert alert-secondary py-3 text-center mb-0 font-weight-bold">
                                        <i class="fas fa-lock mr-1"></i> Salida Finalizada / Despachada
                                    </div>
                                @else
                                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold py-3 shadow" id="btn-confirm-sale" disabled>
                                        <i class="ti ti-check me-1 fs-5"></i> Seleccione un asiento
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        @else
        <div class="card border-0 shadow-sm text-center py-5">
            <div class="card-body">
                <i class="ti ti-alert-triangle text-warning display-4 mb-3"></i>
                <h4>No hay salidas seleccionadas</h4>
                <p class="text-muted">Por favor programa una salida para poder emitir pasajes.</p>
                <a href="{{ route('admin.salidas.create') }}" class="btn btn-primary fw-bold">
                    <i class="ti ti-plus me-1"></i> Programar Nueva Salida
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@section("scripts")
<script>
    /**
     * ============================================================================
     * [GUÍA DE SCRIPTS]: PUNTO DE VENTA Y PLANO DE 32 ASIENTOS
     * ============================================================================
     * Controla el flujo completo de emisión de pasajes de Transportes AMÉRICA:
     * 1. Plano interactivo: Selección de asiento disponible (1 al 32).
     * 2. Búsqueda automática de pasajero por DNI mediante AJAX (ClienteController).
     * 3. Emisión instantánea por AJAX y auto-impresión silenciosa en ticketera térmica de 80mm.
     * 4. Alertas SweetAlert2: Validación de asiento, confirmación de despacho y manejo de errores.
     */
    let selectedSeat = null; // Modo individual: 1 asiento por boleto

    $(document).ready(function() {
        bindSeatEvents();
        bindClienteSearch();
        bindFormVenta();
        bindFinalizarVenta();

        // [AUTO-IMPRESIÓN]: Si hay una venta en sesión flash, disparar impresión de inmediato
        @if(session('venta_id'))
        generarEImprimirComprobante("{{ route('admin.ventas.ticket', session('venta_id')) }}");
        @endif
    });

    /**
     * ------------------------------------------------------------------------
     * [ALERTA SWEETALERT2: FINALIZAR VENTA / DESPACHAR SALIDA]
     * ------------------------------------------------------------------------
     * Permite cerrar el bus con los pasajeros actuales (ej. 10 pasajeros)
     * y genera una nueva salida limpia con todos los 32 asientos listos.
     */
    function bindFinalizarVenta() {
        $(document).on('click', '.btn-finalizar-venta', function() {
            const salidaId = $(this).data('salida-id');
            const pasajeros = $(this).data('pasajeros');
            const codigo = $(this).data('codigo');

            Swal.fire({
                title: '¿Finalizar Venta de Salida?',
                html: `<div class="text-left p-2">` +
                      `<p class="mb-2">¿Desea cerrar la venta para la salida <b>${codigo}</b>?</p>` +
                      `<div class="p-3 rounded mb-2" style="background:#e8f5e9; border:1px solid #c8e6c9; color:#2e7d32;">` +
                      `<i class="fas fa-bus mr-2"></i><b>El bus partirá con ${pasajeros} pasajero(s) a bordo.</b>` +
                      `</div>` +
                      `<small class="text-muted">Al finalizar, la salida se registrará como <b>Despachada / Finalizada</b> y no se emitirán más pasajes.</small>` +
                      `</div>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-check mr-1"></i> Sí, Finalizar Venta',
                cancelButtonText: 'Continuar Vendiendo'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Procesando...',
                        text: 'Cerrando venta y despachando salida...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    $.ajax({
                        url: `/ventas/finalizar/${salidaId}`,
                        type: 'POST',
                        data: {
                            _token: "{{ csrf_token() }}",
                            accion: 'finalizar'
                        },
                        success: function(res) {
                            if (res.status) {
                                Swal.fire({
                                    icon: 'success',
                                    title: '¡Venta Finalizada!',
                                    html: `<div class="text-left p-2">` +
                                          `<p class="mb-2">La salida <b>${codigo}</b> ha sido despachada con <b>${pasajeros} pasajero(s)</b>.</p>` +
                                          `<div class="p-3 rounded text-success mb-2" style="background:#e8f5e9; border:1px solid #c8e6c9;">` +
                                          `<i class="fas fa-check-double mr-1"></i> <b>Todos los asientos están DISPONIBLES para la nueva venta (${res.nueva_salida_codigo || ''}).</b>` +
                                          `</div>` +
                                          `</div>`,
                                    showCancelButton: true,
                                    confirmButtonColor: '#28a745',
                                    cancelButtonColor: '#7367f0',
                                    confirmButtonText: '<i class="fas fa-ticket-alt mr-1"></i> Iniciar Nueva Venta',
                                    cancelButtonText: '<i class="fas fa-list mr-1"></i> Ver Listado de Pasajes'
                                }).then((action) => {
                                    if (action.isConfirmed) {
                                        window.location.href = res.redirect_url;
                                    } else {
                                        window.location.href = "{{ route('admin.ventas.listado') }}";
                                    }
                                });
                            }
                        },
                        error: function(err) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'No se pudo finalizar la venta. Intente nuevamente.',
                                confirmButtonColor: '#f97316'
                            });
                        }
                    });
                }
            });
        });

        // Reabrir Venta
        $(document).on('click', '.btn-reabrir-salida', function() {
            const salidaId = $(this).data('salida-id');
            const codigo = $(this).data('codigo');

            Swal.fire({
                title: '¿Reabrir Venta de Pasajes?',
                text: `¿Desea volver a habilitar la venta de boletos para la salida ${codigo}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#f59e0b',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-undo-alt mr-1"></i> Sí, Reabrir Venta',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/ventas/finalizar/${salidaId}`,
                        type: 'POST',
                        data: {
                            _token: "{{ csrf_token() }}",
                            accion: 'reabrir'
                        },
                        success: function(res) {
                            if (res.status) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Venta Reabierta',
                                    text: res.message,
                                    timer: 1800,
                                    showConfirmButton: false
                                }).then(() => {
                                    location.reload();
                                });
                            }
                        }
                    });
                }
            });
        });
    }

    // 3. Envío del Formulario de Venta: Genera la boleta y abre el cuadro de impresión
    function bindFormVenta() {
        $("#form-venta-pasaje").on("submit", function(e) {
            e.preventDefault();

            const form = $(this);
            const btn = $("#btn-confirm-sale");
            const asientos = $("#input-selected-seats").val();
            const dni = $("#dni_pasajero").val().trim();
            const nombre = $("#nombre_pasajero").val().trim();

            if (!asientos) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Asiento requerido',
                    text: 'Por favor selecciona un asiento disponible en el plano del bus.',
                    confirmButtonColor: '#7367f0'
                });
                return;
            }

            if (!dni || !nombre) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Datos de pasajero incompletos',
                    text: 'Por favor ingrese el número de DNI y nombres completos.',
                    confirmButtonColor: '#7367f0'
                });
                return;
            }

            btn.prop('disabled', true);
            const originalBtnText = btn.html();
            btn.html('<i class="ti ti-loader rotate me-1"></i> Emitiendo...');

            // 2. Procesar venta vía AJAX directamente sin alerta modal de carga
            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: form.serialize(),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                success: function(response) {
                    if (response.status) {
                        // Pintar asiento como ocupado (rojo) inmediatamente
                        const seatElem = $(`.seat-card-item[data-seat="${response.asiento}"]`);
                        if (seatElem.length) {
                            seatElem.removeClass('disponible seleccionado').addClass('ocupado');
                        }

                        // Limpiar formulario y selección
                        selectedSeat = null;
                        updateSummary();
                        $("#dni_pasajero").val('');
                        $("#nombre_pasajero").val('');
                        $("#dni-feedback").html('');

                        // 3. Cargar e imprimir automáticamente el comprobante en tamaño térmico (PDF 80mm)
                        abrirImpresionIframe(response.pdf_url || response.ticket_url);
                    } else {
                        btn.prop('disabled', false).html(originalBtnText);
                        Swal.fire({
                            icon: 'error',
                            title: 'No se pudo emitir',
                            text: response.message || 'Error al registrar la venta.',
                            confirmButtonColor: '#7367f0'
                        });
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html(originalBtnText);
                    let msg = 'Ocurrió un error inesperado al procesar la venta.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Error de emisión',
                        text: msg,
                        confirmButtonColor: '#7367f0'
                    });
                }
            });
        });
    }

    function abrirImpresionIframe(ticketUrl) {
        generarEImprimirComprobante(ticketUrl);
    }

    // 1. Manejo de selección individual de asiento (1 asiento por boleto)
    function bindSeatEvents() {
        $(".seat-card-item").off("click").on("click", function() {
            @if($salidaSeleccionada && $salidaSeleccionada->estado == 'Finalizado')
            Swal.fire({
                icon: 'info',
                title: 'Salida Finalizada',
                text: 'Esta salida ya se encuentra despachada y cerrada. Si necesita emitir más boletos, haga clic en "Reabrir Venta".',
                confirmButtonColor: '#7367f0'
            });
            return;
            @endif

            if ($(this).hasClass("ocupado") || $(this).hasClass("reservado")) {
                return;
            }

            const seatNum = $(this).attr("data-seat");
            const seatPrecio = parseFloat($(this).attr("data-precio"));

            // Si se hace clic en el mismo que ya está seleccionado, se desmarca
            if ($(this).hasClass("seleccionado")) {
                $(this).removeClass("seleccionado").addClass("disponible");
                selectedSeat = null;
            } else {
                // Deseleccionar cualquier asiento previo para garantizar 1 solo asiento por boleto
                $(".seat-card-item.seleccionado").removeClass("seleccionado").addClass("disponible");
                // Marcar el nuevo asiento
                $(this).removeClass("disponible").addClass("seleccionado");
                selectedSeat = { num: seatNum, precio: seatPrecio };
            }

            updateSummary();
        });
    }

    function updateSummary() {
        const seatsContainer = $("#selected-seats-list");
        const totalContainer = $("#total-amount");
        const btnConfirm = $("#btn-confirm-sale");
        const inputSeats = $("#input-selected-seats");

        if (!selectedSeat) {
            seatsContainer.html('<span class="badge bg-label-secondary text-muted">Ningún asiento seleccionado</span>');
            totalContainer.text("S/ 0.00");
            inputSeats.val("");
            btnConfirm.prop("disabled", true);
            btnConfirm.html('<i class="ti ti-check me-1 fs-5"></i> Seleccione un asiento');
        } else {
            seatsContainer.html(`
                <span class="badge bg-primary fs-6 p-2 shadow-xs">
                    <i class="ti ti-armchair me-1"></i> Asiento #${selectedSeat.num} (S/ ${selectedSeat.precio.toFixed(2)})
                </span>
            `);

            totalContainer.text(`S/ ${selectedSeat.precio.toFixed(2)}`);
            inputSeats.val(selectedSeat.num);
            btnConfirm.prop("disabled", false);
            btnConfirm.html(`<i class="ti ti-check me-1 fs-5"></i> Confirmar Venta (Asiento #${selectedSeat.num})`);
        }
    }

    // 2. Búsqueda de cliente por DNI/RUC
    function bindClienteSearch() {
        $("#btn-buscar-dni").on("click", function() {
            const doc = $("#dni_pasajero").val().trim();
            const feedback = $("#dni-feedback");

            if (!doc) {
                feedback.html('<span class="text-danger">Por favor ingresa un número de DNI o RUC.</span>');
                return;
            }

            feedback.html('<span class="text-primary"><i class="ti ti-loader rotate"></i> Buscando cliente...</span>');

            fetch(`{{ route('admin.clientes.buscar') }}?documento=${encodeURIComponent(doc)}`)
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success' && data.cliente) {
                        const nombreCompleto = data.cliente.nombres + (data.cliente.apellidos ? ' ' + data.cliente.apellidos : '');
                        $("#nombre_pasajero").val(nombreCompleto);
                        feedback.html(`<span class="text-success"><i class="ti ti-check"></i> Pasajero encontrado en directorio.</span>`);
                    } else {
                        feedback.html(`<span class="text-warning"><i class="ti ti-info-circle"></i> No registrado previamente. Ingrese los nombres.</span>`);
                        $("#nombre_pasajero").focus();
                    }
                })
                .catch(err => {
                    feedback.html(`<span class="text-muted">Nuevo pasajero. Complete los nombres.</span>`);
                    $("#nombre_pasajero").focus();
                });
        });

        // Buscar al presionar Enter en el input DNI
        $("#dni_pasajero").on("keypress", function(e) {
            if (e.which === 13) {
                e.preventDefault();
                $("#btn-buscar-dni").click();
            }
        });
    }

    // Abre directamente el cuadro de impresión nativo del navegador con el ticket PDF (80mm)
    function generarEImprimirComprobante(pdfUrl) {
        function isMobile() {
            return window.innerWidth <= 768 || /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
        }

        if (isMobile()) {
            window.open(pdfUrl, '_blank');
            return;
        }

        const oldFrames = document.querySelectorAll('.ticket-printer-frame');
        oldFrames.forEach(el => el.remove());

        var iframe = document.createElement('iframe');
        iframe.className = 'ticket-printer-frame';
        iframe.style.position = 'fixed';
        iframe.style.right = '0';
        iframe.style.bottom = '0';
        iframe.style.width = '0';
        iframe.style.height = '0';
        iframe.style.border = '0';
        document.body.appendChild(iframe);

        let printed = false;
        function doPrint() {
            if (printed) return;
            printed = true;
            try {
                iframe.contentWindow.focus();
                iframe.contentWindow.print();
            } catch (e) {
                console.warn('Error al imprimir iframe, abriendo PDF:', e);
                window.open(pdfUrl, '_blank');
            }
        }

        iframe.onload = function() {
            setTimeout(doPrint, 250);
        };
        setTimeout(doPrint, 800);

        iframe.src = pdfUrl;
    }
</script>

<style>
    .seat-card-item {
        width: 48px;
        height: 50px;
        border-radius: 12px;
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        user-select: none;
        box-shadow: 0 2px 4px rgba(0,0,0,0.03);
    }
    
    .seat-card-item .seat-icon {
        font-size: 1.15rem;
        line-height: 1;
        margin-bottom: 1px;
    }
    
    .seat-card-item .seat-number {
        font-size: 0.72rem;
        font-weight: 700;
        line-height: 1;
    }
    
    /* Estados de Asientos */
    .seat-card-item.disponible {
        border-color: #7367f0;
        color: #7367f0;
        background-color: #ffffff;
    }
    .seat-card-item.disponible:hover {
        transform: translateY(-2px);
        background-color: #f2f0fe;
        border-color: #655bd3;
        box-shadow: 0 4px 10px rgba(115, 103, 240, 0.2);
    }
    .seat-card-item.seleccionado {
        border-color: #655bd3 !important;
        color: #ffffff !important;
        background-color: #7367f0 !important;
        box-shadow: 0 0 0 3px rgba(115, 103, 240, 0.35) !important;
    }
    .seat-card-item.ocupado {
        border-color: #dc2626 !important;
        color: #ffffff !important;
        background-color: #ea5455 !important;
        cursor: not-allowed;
        box-shadow: 0 2px 5px rgba(234, 84, 85, 0.3) !important;
    }
    .seat-card-item.reservado {
        border-color: #fcd34d;
        color: #d97706;
        background-color: #fffbeb;
    }
</style>
@endsection
