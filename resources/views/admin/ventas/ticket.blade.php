<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprobante - {{ $serie_correlativo }}</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, 'Lucida Console', monospace, sans-serif;
            font-size: 11px;
            color: #000;
            background-color: #e5e7eb;
            padding: 20px 0;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .ticket-wrapper {
            width: 78mm;
            max-width: 100%;
            margin: 0 auto;
            background: #ffffff;
            padding: 16px 12px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.15);
        }

        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
        .text-uppercase { text-transform: uppercase; }

        .linea-punteada {
            border-top: 1px dashed #000;
            margin: 7px 0;
            width: 100%;
        }

        /* 1. Cabecera */
        .empresa-nombre {
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 0.3px;
            margin-bottom: 2px;
        }

        .empresa-ruc {
            font-size: 12.5px;
            font-weight: bold;
            margin-bottom: 3px;
        }

        .empresa-direccion {
            font-size: 9.5px;
            line-height: 1.25;
            margin-bottom: 7px;
        }

        .tipo-comprobante {
            font-size: 12.5px;
            font-weight: bold;
            letter-spacing: 0.4px;
            margin-top: 6px;
        }

        .numero-comprobante {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 6px;
        }

        /* 2. Fechas e Itinerario */
        .bloque-datos {
            font-size: 10.5px;
            line-height: 1.35;
            margin: 5px 0;
        }

        .bloque-datos p {
            margin: 1.5px 0;
        }

        .asiento-linea {
            font-size: 12.5px;
            font-weight: bold;
        }

        /* 3. Tabla Detalle */
        .tabla-detalle {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
            margin: 4px 0;
        }

        .tabla-detalle th {
            padding: 2px 0;
            font-weight: bold;
        }

        .tabla-detalle td {
            padding: 2px 0;
            vertical-align: top;
        }

        /* 4. Resumen Totales */
        .tabla-totales {
            width: 100%;
            font-size: 10.5px;
            margin: 4px 0;
            border-collapse: collapse;
        }

        .tabla-totales td {
            padding: 1.5px 0;
        }

        .total-letras {
            font-size: 9.5px;
            font-weight: bold;
            margin: 5px 0 3px 0;
            text-align: left;
        }

        /* 5. Pie de página */
        .texto-sunat {
            font-size: 8.5px;
            text-align: center;
            line-height: 1.25;
            margin: 5px 0;
        }

        .condiciones-transporte {
            font-size: 8px;
            text-align: center;
            line-height: 1.25;
            margin: 5px 0;
        }

        .qr-area {
            text-align: center;
            margin: 8px 0 4px 0;
        }

        .qr-area img {
            width: 110px;
            height: 110px;
            display: inline-block;
        }

        .whatsapp-bloque {
            font-size: 15px;
            font-weight: bold;
            text-align: center;
            margin-top: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .no-print {
            text-align: center;
            margin-bottom: 15px;
        }

        .btn-imprimir {
            background-color: #7367f0;
            color: #ffffff;
            border: none;
            padding: 10px 22px;
            font-size: 14px;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(115, 103, 240, 0.35);
        }

        .btn-imprimir:hover {
            background-color: #5e50ee;
        }

        @media print {
            html, body {
                background: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
                width: 100% !important;
            }

            .no-print {
                display: none !important;
            }

            .ticket-wrapper {
                width: 100% !important;
                max-width: 100% !important;
                padding: 4px 6px;
                margin: 0 auto;
                box-shadow: none !important;
            }

            @page {
                size: 80mm 230mm;
                margin: 0mm;
            }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <button class="btn-imprimir" onclick="window.print()">🖨️ IMPRIMIR COMPROBANTE TÉRMICO (80mm)</button>
    </div>

    <div class="ticket-wrapper">
        <!-- 1. Encabezado de la Empresa (Guiado por referencia) -->
        <div class="text-center">
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 5px;">
                <tr>
                    <td style="width: 38%; text-align: left; vertical-align: middle; padding-right: 4px;">
                        @if(!empty($busLogoBase64))
                            <img src="{{ $busLogoBase64 }}" style="width: 100%; max-height: 52px; object-fit: contain; border-radius: 3px;" alt="Bus Transportes América">
                        @else
                            <img src="{{ asset('assets/img/illustrations/bus-america-ticket.jpg') }}" style="width: 100%; max-height: 52px; object-fit: contain; border-radius: 3px;" alt="Bus Transportes América">
                        @endif
                    </td>
                    <td style="width: 62%; text-align: center; vertical-align: middle;">
                        <div style="font-size: 8.5px; font-weight: bold; letter-spacing: 0.5px; text-transform: uppercase; color: #111;">EMPRESA DE TRANSPORTES</div>
                        <div style="font-size: 16px; font-weight: 900; letter-spacing: 1.5px; font-family: 'Arial Black', Impact, sans-serif; text-transform: uppercase; line-height: 1.1; margin: 2px 0; color: #000;">AMÉRICA</div>
                        <div style="font-size: 7.2px; font-weight: bold; letter-spacing: 0.5px; text-transform: uppercase; background-color: #000; color: #ffffff; padding: 1.5px 5px; display: inline-block; border-radius: 2px;">SERVICIO INTERPROVINCIAL</div>
                    </td>
                </tr>
            </table>

            <div class="empresa-nombre" style="font-size: 12px; margin-top: 3px;">{{ $empresa_nombre }}</div>
            <div class="empresa-ruc">RUC: {{ $empresa_ruc }}</div>
            <div class="empresa-direccion">
                {{ $empresa_direccion }}
            </div>

            <div class="linea-punteada"></div>

            <div class="tipo-comprobante">BOLETA DE VENTA ELECTRONICA</div>
            <div class="numero-comprobante">{{ $serie_correlativo }}</div>
        </div>

        <!-- 2. Fecha y Hora de Emisión -->
        <div class="bloque-datos text-left">
            <p><span class="fw-bold">Fecha:</span> {{ $venta->created_at ? $venta->created_at->format('d/m/Y') : date('d/m/Y') }} &nbsp; <span class="fw-bold">HORA:</span> {{ $venta->created_at ? $venta->created_at->format('h:i:sA') : date('h:i:sA') }}</p>
        </div>

        <!-- 3. Datos del Destino, Fecha de Viaje y Pasajero -->
        <div class="bloque-datos text-left">
            <p><span class="fw-bold">Destino:</span> <span class="fw-bold text-uppercase">{{ $ruta_nombre }}</span></p>
            <p><span class="fw-bold">Fecha de Viaje:</span> {{ $fecha_viaje_es }}</p>
            <p><span class="fw-bold">Hora de Viaje:</span> <span class="fw-bold">{{ $hora_viaje }}</span></p>
            <p class="asiento-linea"><span class="fw-bold">Asiento:</span> {{ $asientos }}</p>
            <p><span class="fw-bold">DNI:</span> {{ $venta->dni_pasajero }}</p>
            <p><span class="fw-bold">Pasajero:</span> <span class="text-uppercase">{{ $venta->nombre_pasajero }}</span></p>
        </div>

        <div class="linea-punteada"></div>

        <!-- 4. Detalle de Boletos -->
        <table class="tabla-detalle">
            <thead>
                <tr>
                    <th class="text-left" style="width: 14%;">Cant.</th>
                    <th class="text-left" style="width: 52%;">Detalle</th>
                    <th class="text-right" style="width: 17%;">P.U.</th>
                    <th class="text-right" style="width: 17%;">Sub Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-left">{{ $total_asientos }}</td>
                    <td class="text-left text-uppercase">PASAJE {{ $ruta_nombre }}</td>
                    <td class="text-right">{{ number_format($precio_unitario, 2) }}</td>
                    <td class="text-right">{{ number_format($total_monto, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <!-- 5. Subtotales e Impuestos (Inafecta / IGV / Total) -->
        <table class="tabla-totales">
            <tr>
                <td class="text-left">OP. INAFECTA</td>
                <td class="text-right">S/ {{ number_format($total_monto, 2) }}</td>
            </tr>
            <tr>
                <td class="text-left">IGV.</td>
                <td class="text-right">0.00</td>
            </tr>
            <tr>
                <td class="text-left fw-bold" style="font-size: 11.5px;">TOTAL VENTA</td>
                <td class="text-right fw-bold" style="font-size: 11.5px;">S/ {{ number_format($total_monto, 2) }}</td>
            </tr>
        </table>

        <!-- Total en letras -->
        <div class="total-letras text-uppercase">
            {{ $monto_en_letras }}
        </div>

        <div class="linea-punteada"></div>

        <!-- 6. Atendido por -->
        <div class="bloque-datos text-left">
            <p><span class="fw-bold">Atendido por:</span> <span class="text-uppercase">{{ $atendido_por }}</span></p>
        </div>

        <div class="linea-punteada"></div>

        <!-- 7. Pie Informativo SUNAT -->
        <div class="texto-sunat">
            Representación impresa de la boleta de venta electrónica generada desde el sistema facturador SUNAT. Puede verificarla utilizando su clave SOL.<br>
            <span class="fw-bold">{{ $empresa_web }}</span>
        </div>

        <div class="linea-punteada"></div>

        <!-- 8. Cláusulas y Términos de Transporte Oficiales -->
        <div class="condiciones-transporte">
            Mayores de 5 años pagan su pasaje.<br>
            Obligatorio presentarse media hora antes de la partida portando su DNI original (adultos y niños)<br>
            Menor de edad que no viaja con sus padres presentar autorizacion notarial y DNI.<br>
            Postergaciones con 4 horas de anticipación<br>
            <span class="fw-bold">INTRANSFERIBLE NO REEMBOLSABLE</span>
        </div>

        <!-- 9. Código QR Oficial SUNAT -->
        <div class="qr-area">
            <img src="{{ asset('assets/img/qr.yape/qr.yape.png') }}"
                alt="Código QR Yape"
                style="width: 110px; height: 110px; object-fit: contain;">
        </div>

        <!-- 10. WhatsApp y Contacto -->
        <div class="whatsapp-bloque">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="#000" viewBox="0 0 16 16">
                <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.364 2.76 1.057 3.96L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592z"/>
            </svg>
            <span>972479967</span>
        </div>
    </div>

    <script>
        // Auto-impresión nativa para ticketeras térmicas de 80mm
        window.addEventListener('DOMContentLoaded', function () {
            var params = new URLSearchParams(window.location.search);
            if (params.get('print') === '1' || params.get('autoprint') === '1' || window.self !== window.top) {
                setTimeout(function () {
                    window.print();
                }, 350);
            }
        });
    </script>
</body>
</html>
