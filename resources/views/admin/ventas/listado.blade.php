@extends("admin.template")

@section("content")
    <div class="row gy-4">

        <!-- Notificaciones de éxito o error -->
        @if(session('success'))
            <div class="col-12">
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                    <i class="ti ti-circle-check fs-4 me-2"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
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

        <!-- Header Banner -->
        <div class="col-12">
            <div class="card bg-primary text-white shadow-none"
                style="background: linear-gradient(135deg, #7367f0 0%, #655bd3 100%);">
                <div class="card-body p-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div>
                        <h4 class="card-title text-white fw-bold mb-1">
                            <i class="ti ti-list-details me-2"></i>Listado de Pasajes Vendidos
                        </h4>
                        <p class="card-text mb-0 text-white-50">
                            Historial consolidado con búsqueda rápida, ordenamiento y paginación DataTables.
                        </p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.ventas') }}"
                            class="btn btn-light text-primary fw-bold px-3 py-2 shadow-sm">
                            <i class="ti ti-plus me-1"></i> Emitir Nuevo Pasaje
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tarjetas de Resumen Rápido -->
        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <span class="text-muted fw-semibold d-block mb-1">Boletos Emitidos</span>
                        <h3 class="card-title mb-0 fw-bold text-dark">{{ $totalPasajes }}</h3>
                        <small class="text-success fw-semibold"><i class="ti ti-ticket me-1"></i>Total confirmados</small>
                    </div>
                    <div
                        class="avatar avatar-lg rounded-circle bg-label-primary p-2 d-flex align-items-center justify-content-center">
                        <i class="ti ti-armchair fs-2 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <span class="text-muted fw-semibold d-block mb-1">Total Recaudado</span>
                        <h3 class="card-title mb-0 fw-bold text-success">S/ {{ number_format($totalRecaudado, 2) }}</h3>
                        <small class="text-muted fw-semibold">Ingresos en caja</small>
                    </div>
                    <div
                        class="avatar avatar-lg rounded-circle bg-label-success p-2 d-flex align-items-center justify-content-center">
                        <i class="ti ti-currency-dollar fs-2 text-success"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <span class="text-muted fw-semibold d-block mb-1">Empresa</span>
                        <h4 class="card-title mb-0 fw-bold text-dark">TRANSPORTES AMÉRICA</h4>
                        <small class="text-primary fw-semibold"><i class="ti ti-shield-check me-1"></i>Sistema
                            Oficial</small>
                    </div>
                    <div
                        class="avatar avatar-lg rounded-circle bg-label-info p-2 d-flex align-items-center justify-content-center">
                        <i class="ti ti-bus fs-2 text-info"></i>
                    </div>
                </div>
            </div>
        </div>


        <div class="col-12" id="basic-table">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center py-3">
                    <div class="card-title mb-0">
                        <h5 class="card-title mb-0 fw-bold d-flex align-items-center gap-2 text-dark">
                            <i class="fas fa-receipt text-primary mr-2"></i>
                            <span>Registro Oficial de Pasajes Vendidos</span>
                        </h5>
                    </div>
                    <div class="card-tools ml-auto">
                        <a href="{{ route('admin.ventas') }}" class="btn btn-primary font-weight-bold shadow-sm ml-auto">
                            <i class="fas fa-plus mr-1"></i> Nuevo Pasaje
                        </a>
                    </div>
                </div>

                <div class="p-3">
                    @if($ventas->isNotEmpty())
                        <div class="table-responsive" style="overflow-y: visible !important;">
                            <table class="table table-hover table-sm align-middle mb-0" id="tabla-ventas" style="width: 100%;">
                                <thead class="table-light">
                                    <tr>
                                        <th>Código</th>
                                        <th>Fecha Emisión</th>
                                        <th>Pasajero</th>
                                        <th>Ruta</th>
                                        <th>Bus Asignado</th>
                                        <th>Asiento</th>
                                        <th>Monto</th>
                                        <th>Método</th>
                                        <th>Estado</th>
                                        <th class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($ventas as $v)
                                        <tr>
                                            <td><span class="fw-bold text-primary">#{{ $v->codigo }}</span></td>
                                            <td><small class="text-muted"><i
                                                        class="ti ti-calendar me-1"></i>{{ $v->created_at ? $v->created_at->format('d/m/Y H:i') : 'N/A' }}</small>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-column">
                                                    <span class="fw-bold text-dark">{{ $v->nombre_pasajero }}</span>
                                                    <small class="text-muted">Doc: {{ $v->dni_pasajero }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-label-info fw-semibold">
                                                    {{ $v->salida && $v->salida->ruta ? ($v->salida->ruta->origen . ' ➔ ' . $v->salida->ruta->destino) : ($v->salida->ruta_nombre ?? 'N/A') }}
                                                </span>
                                            </td>
                                            <td>
                                                <small class="text-muted fw-semibold">
                                                    {{ $v->salida && $v->salida->bus ? ($v->salida->bus->unidad . ' (' . $v->salida->bus->placa . ')') : 'N/A' }}
                                                </small>
                                            </td>
                                            <td>
                                                @foreach($v->boletos as $b)
                                                    <span class="badge bg-label-primary fw-bold me-1"><i
                                                            class="ti ti-armchair me-1"></i>{{ $b->asiento }}</span>
                                                @endforeach
                                            </td>
                                            <td class="fw-bold fs-6 text-success">S/ {{ number_format($v->total, 2) }}</td>
                                            <td><span class="badge bg-label-secondary">{{ $v->metodo_pago }}</span></td>
                                            <td>
                                                @if($v->estado == "Confirmado")
                                                    <span class="badge bg-success">Confirmado</span>
                                                @elseif($v->estado == "Reservado")
                                                    <span class="badge bg-warning">Reservado</span>
                                                @else
                                                    <span class="badge bg-danger">Anulado</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <div class="dropdown">
                                                    <button type="button" class="btn btn-sm btn-default dropdown-toggle"
                                                        data-toggle="dropdown" data-bs-toggle="dropdown" aria-haspopup="true"
                                                        aria-expanded="false" title="Acciones">
                                                        <i class="fas fa-bars mr-1"></i> Acciones
                                                    </button>
                                                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-end shadow border-0 py-1"
                                                        style="min-width: 195px; z-index: 1055;">
                                                        <a class="dropdown-item btn-confirm-comprobante py-2"
                                                            href="javascript:void(0);"
                                                            data-url="{{ route('admin.ventas.ticket', $v->id) }}"
                                                            data-id="{{ $v->id }}">
                                                            <i class="fas fa-file-invoice text-primary mr-2"></i>
                                                            <span class="font-weight-bold">Generar Boleta</span>
                                                        </a>

                                                        @if($v->estado != 'Anulado')
                                                            <div class="dropdown-divider my-1"></div>
                                                            <a class="dropdown-item text-danger btn-anular-venta py-2"
                                                                href="javascript:void(0);" data-id="{{ $v->id }}"
                                                                data-codigo="{{ $v->codigo }}">
                                                                <i class="fas fa-trash-alt mr-2"></i>
                                                                <span>Anular Venta</span>
                                                            </a>
                                                            <form id="form-anular-{{ $v->id }}" method="POST"
                                                                action="{{ route('admin.ventas.destroy', $v->id) }}" class="d-none">
                                                                @csrf
                                                                @method('DELETE')
                                                            </form>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="ti ti-ticket-off fs-1 d-block mb-2 text-secondary"></i>
                            <h5>No hay pasajes vendidos en el registro</h5>
                            <p class="text-muted mb-3">Las ventas que emitas en taquilla aparecerán automáticamente en este
                                listado.</p>
                            <a href="{{ route('admin.ventas') }}" class="btn btn-primary fw-bold">
                                <i class="ti ti-ticket me-1"></i> Ir a Venta de Pasajes
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Ver Comprobante Térmico (Idéntico a Boleta Electrónica 80mm) -->
    <div class="modal fade" id="modalVerBoleto" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
            <div class="modal-content border-0 shadow-lg rounded-3">
                <div class="modal-header py-2 px-3 bg-dark text-white d-flex justify-content-between align-items-center">
                    <span class="small fw-bold">
                        <i class="ti ti-printer me-1 text-warning"></i> Boleta de Venta Electrónica (80mm)
                    </span>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <div class="modal-body p-3 d-flex justify-content-center"
                    style="background-color: #525659; overflow-y: auto; max-height: 75vh;">
                    <!-- Papel Térmico idéntico a la imagen -->
                    <div id="printable-ticket-paper" class="ticket-thermal-preview bg-white text-dark shadow-sm p-3">
                        <!-- Cabecera Guiada por Referencia -->
                        <div class="text-center">
                            <table style="width: 100%; border-collapse: collapse; margin-bottom: 5px;">
                                <tr>
                                    <td style="width: 38%; text-align: left; vertical-align: middle; padding-right: 4px;">
                                        <img src="{{ asset('assets/img/illustrations/bus-america-ticket.jpg') }}"
                                            style="width: 100%; max-height: 50px; object-fit: contain; border-radius: 3px;"
                                            alt="Bus Transportes América">
                                    </td>
                                    <td style="width: 62%; text-align: center; vertical-align: middle;">
                                        <div
                                            style="font-size: 8px; font-weight: bold; letter-spacing: 0.4px; text-transform: uppercase; color: #111;">
                                            EMPRESA DE TRANSPORTES</div>
                                        <div
                                            style="font-size: 15px; font-weight: 900; letter-spacing: 1.2px; font-family: 'Arial Black', Impact, sans-serif; text-transform: uppercase; line-height: 1.1; margin: 2px 0; color: #000;">
                                            AMÉRICA</div>
                                        <div
                                            style="font-size: 7px; font-weight: bold; letter-spacing: 0.4px; text-transform: uppercase; background-color: #000; color: #ffffff; padding: 1.5px 5px; display: inline-block; border-radius: 2px;">
                                            SERVICIO INTERPROVINCIAL</div>
                                    </td>
                                </tr>
                            </table>

                            <div class="fw-bold" style="font-size: 11.5px; margin-top: 3px;">TRANSPORTES AMÉRICA S.A.C.
                            </div>
                            <div class="fw-bold" style="font-size: 11px;">RUC: 20447104122</div>
                            <div style="font-size: 8.5px; line-height: 1.25;">
                                AV. 28 DE JULIO NRO. 1560 LIMA - LIMA - LA VICTORIA<br>
                                Tel: (01) 4233623 Cel.: 999039262
                            </div>

                            <div style="border-top: 1px dashed #000; margin: 6px 0;"></div>

                            <div class="fw-bold" style="font-size: 11.5px; letter-spacing: 0.3px;">BOLETA DE VENTA
                                ELECTRONICA</div>
                            <div class="fw-bold mb-1" style="font-size: 13px;" id="modal-correlativo">BV01 - 0007539</div>
                        </div>

                        <div style="font-size: 10px; margin: 5px 0;">
                            <span class="fw-bold">Fecha:</span> <span id="modal-fecha-emision">09/08/2026</span> &nbsp;
                            <span class="fw-bold">HORA:</span> <span id="modal-hora-emision">09:32:15AM</span>
                        </div>

                        <div style="font-size: 10px; line-height: 1.35; margin: 4px 0;">
                            <p class="mb-0"><span class="fw-bold">Destino:</span> <span class="fw-bold text-uppercase"
                                    id="modal-destino">LIMA-HUANUCO</span></p>
                            <p class="mb-0"><span class="fw-bold">Fecha de Viaje:</span> <span
                                    id="modal-fecha-viaje">jueves, 9 agosto, 2026</span></p>
                            <p class="mb-0"><span class="fw-bold">Hora de Viaje:</span> <span class="fw-bold"
                                    id="modal-hora-viaje">10:00 PM</span></p>
                            <p class="mb-0 fw-bold" style="font-size: 12px;"><span class="fw-bold">Asiento:</span> <span
                                    id="modal-asiento" class="text-dark">25</span></p>
                            <p class="mb-0"><span class="fw-bold">DNI:</span> <span id="modal-dni">22509175</span></p>
                            <p class="mb-0"><span class="fw-bold">Pasajero:</span> <span class="text-uppercase"
                                    id="modal-pasajero">BETETA RUBIN, KARINA JULIZA</span></p>
                        </div>

                        <div style="border-top: 1px dashed #000; margin: 6px 0;"></div>

                        <table style="width: 100%; font-size: 9.5px; border-collapse: collapse;">
                            <thead>
                                <tr style="border-bottom: 1px dashed #000;">
                                    <th style="text-align: left; width: 14%;">Cant.</th>
                                    <th style="text-align: left; width: 52%;">Detalle</th>
                                    <th style="text-align: right; width: 17%;">P.U.</th>
                                    <th style="text-align: right; width: 17%;">Sub Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td id="modal-cant">1</td>
                                    <td class="text-uppercase" id="modal-detalle-pasaje">PASAJE LIMA-HUANUCO</td>
                                    <td style="text-align: right;" id="modal-pu">70.00</td>
                                    <td style="text-align: right;" id="modal-subtotal">70.00</td>
                                </tr>
                            </tbody>
                        </table>

                        <div style="border-top: 1px dashed #000; margin: 6px 0;"></div>

                        <table style="width: 100%; font-size: 10px; margin: 3px 0;">
                            <tr>
                                <td>OP. INAFECTA</td>
                                <td style="text-align: right;" id="modal-op-inafecta">S/ 70.00</td>
                            </tr>
                            <tr>
                                <td>IGV.</td>
                                <td style="text-align: right;">0.00</td>
                            </tr>
                            <tr style="font-weight: bold; font-size: 11px;">
                                <td>TOTAL VENTA</td>
                                <td style="text-align: right;" id="modal-total">S/ 70.00</td>
                            </tr>
                        </table>

                        <div style="font-size: 9px; font-weight: bold; text-transform: uppercase; margin: 4px 0;"
                            id="modal-letras">
                            SETENTA CON 00/100 SOLES
                        </div>

                        <div style="border-top: 1px dashed #000; margin: 6px 0;"></div>

                        <div style="font-size: 10px;">
                            <span class="fw-bold">Atendido por:</span> <span class="text-uppercase"
                                id="modal-cajero">MILAGROS</span>
                        </div>

                        <div style="border-top: 1px dashed #000; margin: 6px 0;"></div>

                        <div style="font-size: 8px; text-align: center; line-height: 1.25;">
                            Representación impresa de la boleta de venta electrónica generada desde el sistema facturador
                            SUNAT. Puede verificarla utilizando su clave SOL.<br>
                            <span class="fw-bold">www.transportesamerica.com.pe</span>
                        </div>

                        <div style="border-top: 1px dashed #000; margin: 6px 0;"></div>

                        <div style="font-size: 7.5px; text-align: center; line-height: 1.25;">
                            Mayores de 5 años pagan su pasaje.<br>
                            Obligatorio presentarse media hora antes de la partida portando su DNI original (adultos y
                            niños)<br>
                            Menor de edad que no viaja con sus padres presentar autorizacion notarial y DNI.<br>
                            Postergaciones con 4 horas de anticipación<br>
                            <span class="fw-bold">INTRANSFERIBLE NO REEMBOLSABLE</span>
                        </div>

                        <div class="text-center my-2">
                            <img id="modal-qr" src="" alt="QR SUNAT"
                                style="width: 105px; height: 105px; display: inline-block;">
                        </div>

                        <div class="d-flex align-items-center justify-content-center gap-1 fw-bold"
                            style="font-size: 14px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#000" viewBox="0 0 16 16">
                                <path
                                    d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.364 2.76 1.057 3.96L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592z" />
                            </svg>
                            <span>999039262</span>
                        </div>
                    </div>
                </div>

                <div class="modal-footer py-2 px-3 d-flex justify-content-between align-items-center bg-dark">
                    <button type="button" class="btn btn-sm btn-outline-light" data-bs-dismiss="modal">Cerrar</button>
                    <div class="d-flex gap-2">
                        <a id="modal-link-ticket" href="#" target="_blank" class="btn btn-sm btn-outline-info text-white">
                            <i class="ti ti-external-link me-1"></i> Abrir Ticket
                        </a>
                        <button type="button" onclick="imprimirTicketDirecto()" class="btn btn-sm btn-primary fw-bold">
                            <i class="ti ti-printer me-1"></i> Imprimir (80mm)
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section("scripts")
    <script>
        /**
         * ============================================================================
         * [GUÍA DE SCRIPTS]: LISTADO Y REIMPRESIÓN DE VENTAS
         * ============================================================================
         * 1. DataTables: Paginación y búsqueda rápida de boletos emitidos.
         * 2. Modal Térmico: Previsualización idéntica al ticket de 80mm en pantalla.
         * 3. Impresión Silenciosa (openTicketPrint): Iframe invisible para imprimir
         *    directamente a la ticketera de 80mm sin desconfigurar la pantalla del cajero.
         * 4. Alertas SweetAlert2: Diálogo de confirmación para reimpresión y anulación.
         */
        let activeTicketUrl = '';

        $(document).ready(function () {
            // Inicializar enlace de datos del modal
            bindModalBoleto();

            /**
             * --------------------------------------------------------------------
             * 1. DATATABLES: TABLA DE VENTAS
             * --------------------------------------------------------------------
             */
            @if($ventas->isNotEmpty())
                if ($('#tabla-ventas').length) {
                    $('#tabla-ventas').DataTable({
                        paging: true,
                        searching: true,
                        destroy: true,
                        responsive: true,
                        ordering: false,
                        autoWidth: false,
                        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Todos"]],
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
                        columnDefs: [
                            { orderable: false, targets: 9 } // Columna acciones
                        ]
                    });
                }
            @endif
        });

        /**
         * ------------------------------------------------------------------------
         * 2. MODAL PREVISUALIZACIÓN DE TICKET TÉRMICO
         * ------------------------------------------------------------------------
         * Extrae los atributos data-* del botón de la fila y los inyecta en el papel
         * térmico del modal para ver el ticket tal cual saldrá en la impresora.
         */
        function bindModalBoleto() {
            $(".btn-ver-comprobante").on("click", function () {
                const btn = $(this);
                activeTicketUrl = btn.attr("data-url");

                $("#modal-correlativo").text(btn.attr("data-correlativo"));
                $("#modal-fecha-emision").text(btn.attr("data-fecha-emision"));
                $("#modal-hora-emision").text(btn.attr("data-hora-emision"));
                $("#modal-destino").text(btn.attr("data-ruta"));
                $("#modal-fecha-viaje").text(btn.attr("data-fecha-viaje"));
                $("#modal-hora-viaje").text(btn.attr("data-hora-viaje"));
                $("#modal-asiento").text(btn.attr("data-asientos"));
                $("#modal-dni").text(btn.attr("data-dni"));
                $("#modal-pasajero").text(btn.attr("data-pasajero"));

                $("#modal-cant").text(btn.attr("data-total-asientos"));
                $("#modal-detalle-pasaje").text("PASAJE " + btn.attr("data-ruta"));
                $("#modal-pu").text(btn.attr("data-precio-unitario"));
                $("#modal-subtotal").text(btn.attr("data-total"));
                $("#modal-op-inafecta").text("S/ " + btn.attr("data-total"));
                $("#modal-total").text("S/ " + btn.attr("data-total"));
                $("#modal-letras").text(btn.attr("data-letras"));
                $("#modal-cajero").text(btn.attr("data-cajero"));

                $("#modal-link-ticket").attr("href", activeTicketUrl);

                // Generar QR SUNAT en tiempo real
                const qrData = `20447104122|03|BV01|0000000|0.00|${btn.attr("data-total")}|${btn.attr("data-fecha-emision")}|1|${btn.attr("data-dni")}|`;
                const qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=140x140&margin=0&data=" + encodeURIComponent(qrData);
                $("#modal-qr").attr("src", qrUrl);

                const modal = new bootstrap.Modal(document.getElementById('modalVerBoleto'));
                modal.show();
            });
        }

        /**
         * ------------------------------------------------------------------------
         * 3. [ALERTA SWEETALERT2: CONFIRMACIÓN PARA GENERAR / REIMPRIMIR COMPROBANTE]
         * ------------------------------------------------------------------------
         */
        $(document).on('click', '.btn-confirm-comprobante', function (e) {
            e.preventDefault();
            const url = $(this).data('url');

            // [ALERTA: DIÁLOGO DE CONFIRMACIÓN]
            Swal.fire({
                title: 'Generar Comprobante',
                text: '¿Desea generar el comprobante de este servicio?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Si, generar',
                cancelButtonText: 'Cancelar',
                customClass: {
                    confirmButton: 'btn btn-primary me-2',
                    cancelButton: 'btn btn-outline-danger'
                },
                buttonsStyling: false
            }).then(function (result) {
                if (result.isConfirmed || result.value) {
                    // Obtener la URL del ticket e invocar la impresión silenciosa
                    $.ajax({
                        url: url,
                        method: 'GET',
                        dataType: 'json',
                        success: function (r) {
                            if (r && r.status && r.ticket_url) {
                                openTicketPrint(r.ticket_url);
                            } else {
                                openTicketPrint(url);
                            }
                        },
                        error: function () {
                            openTicketPrint(url);
                        }
                    });
                }
            });
        });

        /**
         * ------------------------------------------------------------------------
         * 4. IMPRESIÓN SILENCIOSA VÍA IFRAME OCULTO (80mm)
         * ------------------------------------------------------------------------
         * Carga el ticket en un iframe oculto y llama a window.print() directamente,
         * permitiendo imprimir a la ticketera sin abrir nuevas pestañas.
         */
        function openTicketPrint(pdfUrl) {
            function isMobile() {
                return window.innerWidth <= 768 || /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
            }

            if (isMobile()) {
                window.open(pdfUrl, '_blank');
                return;
            }

            // Limpiar iframes previos
            const oldIframes = document.querySelectorAll('.ticket-printer-iframe');
            oldIframes.forEach(el => el.remove());

            var iframe = document.createElement('iframe');
            iframe.className = 'ticket-printer-iframe';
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
                } catch (err) {
                    console.warn('Error al imprimir iframe, abriendo documento:', err);
                    window.open(pdfUrl, '_blank');
                }
            }

            iframe.onload = function () {
                setTimeout(doPrint, 250);
            };
            setTimeout(doPrint, 800);

            iframe.src = pdfUrl;
        }

        /**
         * ------------------------------------------------------------------------
         * 5. [ALERTA SWEETALERT2: CONFIRMACIÓN PARA ANULAR VENTA DE PASAJE]
         * ------------------------------------------------------------------------
         * Si el cajero confirma, anula el boleto y libera el asiento automáticamente.
         */
        $(document).on('click', '.btn-anular-venta', function (e) {
            e.preventDefault();
            const id = $(this).data('id');
            const codigo = $(this).data('codigo');

            // [ALERTA: ADVERTENCIA ROJA DE ANULACIÓN]
            Swal.fire({
                title: '¿Está seguro de anular la venta ' + codigo + '?',
                text: 'El asiento quedará disponible inmediatamente para nuevos pasajeros.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, anular',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#dc3545',
                customClass: {
                    confirmButton: 'btn btn-danger me-2',
                    cancelButton: 'btn btn-label-secondary'
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#form-anular-' + id).submit();
                }
            });
        });

        function imprimirTicketDirecto() {
            if (activeTicketUrl) {
                openTicketPrint(activeTicketUrl);
            }
        }
    </script>

    <style>
        /* Asegurar que el menú desplegable no sea recortado por la tabla */
        .table-responsive {
            overflow: visible !important;
        }
    </style>

    <style>
        .ticket-thermal-preview {
            width: 320px;
            font-family: Arial, Helvetica, 'Lucida Console', monospace, sans-serif;
            color: #000;
            line-height: 1.25;
            border-radius: 2px;
        }
    </style>

    <style>
        /* Estilos de DataTable idénticos a Vuexy / Hotel con SUNAT */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 0.375rem 0.75rem !important;
            margin-left: 2px !important;
            border-radius: 0.375rem !important;
        }

        .dataTables_wrapper .dataTables_filter input {
            border-radius: 0.375rem !important;
            border: 1px solid #dbdade !important;
            padding: 0.438rem 0.875rem !important;
            margin-left: 0.5rem !important;
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #7367f0 !important;
            box-shadow: 0 0 0 0.25rem rgba(115, 103, 240, 0.15) !important;
            outline: none !important;
        }

        .dataTables_wrapper .dataTables_length select {
            border-radius: 0.375rem !important;
            border: 1px solid #dbdade !important;
            padding: 0.438rem 2rem 0.438rem 0.875rem !important;
        }
    </style>
@endsection