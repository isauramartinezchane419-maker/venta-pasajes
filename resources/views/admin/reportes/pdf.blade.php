<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Ventas - {{ $empresa['nombre'] }}</title>
    <style>
        @page {
            margin: 25px 25px 35px 25px;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: #333;
            margin: 0;
            padding: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        .header-table td {
            vertical-align: middle;
        }
        .empresa-title {
            font-size: 16px;
            font-weight: bold;
            color: #2b2866;
            margin: 0;
            text-transform: uppercase;
        }
        .report-title-box {
            background-color: #f3f2ff;
            border: 1px solid #7367f0;
            border-radius: 6px;
            padding: 8px 12px;
            text-align: center;
        }
        .report-title {
            font-size: 13px;
            font-weight: bold;
            color: #7367f0;
            margin: 0 0 3px 0;
            text-transform: uppercase;
        }
        .kpi-table {
            margin: 12px 0;
        }
        .kpi-box {
            background-color: #f8f9fa;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 6px 10px;
            text-align: center;
        }
        .kpi-label {
            font-size: 8.5px;
            font-weight: bold;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 2px;
        }
        .kpi-value {
            font-size: 13px;
            font-weight: bold;
            color: #1e293b;
        }
        .sales-table {
            margin-top: 8px;
            font-size: 8.5px;
        }
        .sales-table th {
            background-color: #7367f0;
            color: #ffffff;
            padding: 5px 6px;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 8px;
            border: 1px solid #5a50cf;
        }
        .sales-table td {
            padding: 4px 6px;
            border: 1px solid #e2e8f0;
        }
        .sales-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .badge {
            display: inline-block;
            padding: 1px 4px;
            font-size: 7.5px;
            font-weight: bold;
            border-radius: 3px;
        }
        .badge-success { background-color: #d1fae5; color: #065f46; }
        .badge-danger { background-color: #fee2e2; color: #991b1b; text-decoration: line-through; }
        .badge-warning { background-color: #fef3c7; color: #92400e; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .fw-bold { font-weight: bold; }
    </style>
</head>
<body>

    <!-- Header Principal -->
    <table class="header-table">
        <tr>
            <td style="width: 55%;">
                <h1 class="empresa-title">{{ $empresa['nombre'] }}</h1>
                <div style="font-size: 9px; color: #64748b; margin-top: 2px;">
                    <strong>RUC:</strong> {{ $empresa['ruc'] }}<br>
                    <strong>Dirección:</strong> {{ $empresa['direccion'] }}<br>
                    <strong>Teléfono:</strong> {{ $empresa['telefono'] }} | <strong>Web:</strong> {{ $empresa['web'] }}
                </div>
            </td>
            <td style="width: 45%;">
                <div class="report-title-box">
                    <div class="report-title">Reporte General de Ventas</div>
                    <div style="font-size: 9px; color: #475569;">
                        <strong>Período:</strong>
                        {{ $fechaInicio ? \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') : 'Inicio' }} al
                        {{ $fechaFin ? \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') : 'Hoy' }}
                    </div>
                    <div style="font-size: 8px; color: #94a3b8; margin-top: 2px;">
                        Emisión: {{ $fechaGeneracion }} | Generado por: {{ $generadoPor }}
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <!-- Resumen / KPIs -->
    <table class="kpi-table" style="margin-top: 10px;">
        <tr>
            <td style="width: 25%; padding-right: 5px;">
                <div class="kpi-box" style="border-left: 3px solid #10b981;">
                    <div class="kpi-label">Total Recaudado</div>
                    <div class="kpi-value" style="color: #059669;">S/ {{ number_format($totalRecaudado, 2) }}</div>
                </div>
            </td>
            <td style="width: 25%; padding-right: 5px; padding-left: 5px;">
                <div class="kpi-box" style="border-left: 3px solid #7367f0;">
                    <div class="kpi-label">Pasajes Emitidos</div>
                    <div class="kpi-value" style="color: #7367f0;">{{ number_format($totalPasajes) }} Boletos</div>
                </div>
            </td>
            <td style="width: 25%; padding-right: 5px; padding-left: 5px;">
                <div class="kpi-box" style="border-left: 3px solid #0284c7;">
                    <div class="kpi-label">Transacciones</div>
                    <div class="kpi-value" style="color: #0284c7;">{{ number_format($totalTransacciones) }} Ventas</div>
                </div>
            </td>
            <td style="width: 25%; padding-left: 5px;">
                <div class="kpi-box" style="border-left: 3px solid #ef4444;">
                    <div class="kpi-label">Ventas Anuladas</div>
                    <div class="kpi-value" style="color: #dc2626;">{{ $totalAnuladas }} (S/ {{ number_format($montoAnulado, 2) }})</div>
                </div>
            </td>
        </tr>
    </table>

    <!-- Resumen Métodos de Pago -->
    @if(count($metodosResumen) > 0)
    <table style="margin-bottom: 8px; font-size: 8px; background-color: #f1f5f9; border-radius: 4px; padding: 4px;">
        <tr>
            <td style="font-weight: bold; color: #475569; width: 14%;">Desglose Métodos:</td>
            @foreach($metodosResumen as $metodo => $data)
            <td style="padding: 2px 6px;">
                <strong>{{ $metodo }}:</strong> S/ {{ number_format($data['total'], 2) }} ({{ $data['cantidad'] }})
            </td>
            @endforeach
        </tr>
    </table>
    @endif

    <!-- Tabla Detalle de Ventas -->
    <table class="sales-table">
        <thead>
            <tr>
                <th style="width: 6%;"># Venta</th>
                <th style="width: 9%;">Fecha / Hora</th>
                <th style="width: 17%;">Pasajero (DNI)</th>
                <th style="width: 17%;">Ruta</th>
                <th style="width: 12%;">Bus / Salida</th>
                <th class="text-center" style="width: 7%;">Asiento</th>
                <th style="width: 9%;">Método</th>
                <th style="width: 9%;">Vendedor</th>
                <th class="text-right" style="width: 8%;">Total</th>
                <th class="text-center" style="width: 6%;">Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ventas as $v)
            <tr>
                <td class="fw-bold" style="color: #7367f0;">#{{ $v->codigo }}</td>
                <td>
                    {{ \Carbon\Carbon::parse($v->created_at)->format('d/m/Y') }}<br>
                    <span style="color: #64748b; font-size: 7.5px;">{{ \Carbon\Carbon::parse($v->created_at)->format('h:i A') }}</span>
                </td>
                <td>
                    <strong>{{ $v->nombre_pasajero }}</strong><br>
                    <span style="color: #64748b; font-size: 7.5px;">DNI: {{ $v->dni_pasajero }}</span>
                </td>
                <td>
                    @if($v->salida && $v->salida->ruta)
                        {{ $v->salida->ruta->origen }} ➔ {{ $v->salida->ruta->destino }}
                    @else
                        {{ $v->salida->ruta_nombre ?? 'N/A' }}
                    @endif
                </td>
                <td>
                    {{ $v->salida && $v->salida->bus ? $v->salida->bus->unidad : ($v->salida->bus_nombre ?? 'N/A') }}
                    <span style="color: #64748b; font-size: 7.5px;">({{ $v->salida && $v->salida->bus ? $v->salida->bus->placa : '' }})</span>
                </td>
                <td class="text-center fw-bold">
                    {{ $v->boletos->pluck('asiento')->implode(', ') ?: '1' }}
                </td>
                <td>{{ $v->metodo_pago }}</td>
                <td>{{ $v->user?->name ?? 'Admin' }}</td>
                <td class="text-right fw-bold {{ $v->estado == 'Anulado' ? 'badge-danger' : '' }}" style="color: {{ $v->estado == 'Anulado' ? '#991b1b' : '#047857' }};">
                    S/ {{ number_format($v->total, 2) }}
                </td>
                <td class="text-center">
                    @if($v->estado == 'Confirmado')
                        <span class="badge badge-success">OK</span>
                    @elseif($v->estado == 'Reservado')
                        <span class="badge badge-warning">RES</span>
                    @else
                        <span class="badge badge-danger">ANUL</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="10" class="text-center" style="padding: 15px; color: #94a3b8;">
                    No se registraron ventas en el período y filtros seleccionados.
                </td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="background-color: #f1f5f9; font-weight: bold;">
                <td colspan="8" class="text-right" style="padding: 6px; font-size: 9px;">TOTAL RECAUDADO EFECTIVO:</td>
                <td class="text-right" style="padding: 6px; font-size: 10px; color: #047857;">S/ {{ number_format($totalRecaudado, 2) }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>

</body>
</html>

