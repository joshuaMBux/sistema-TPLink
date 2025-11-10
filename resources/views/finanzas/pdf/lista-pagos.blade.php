<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Pagos - {{ date('d/m/Y') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #2c3e50;
            padding-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            color: #2c3e50;
            font-size: 24px;
        }
        .header .info {
            margin-top: 10px;
            color: #7f8c8d;
            font-size: 11px;
        }
        .filters {
            background-color: #ecf0f1;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .filters h3 {
            margin: 0 0 8px 0;
            font-size: 14px;
            color: #34495e;
        }
        .filters p {
            margin: 3px 0;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table thead {
            background-color: #3498db;
            color: white;
        }
        table th {
            padding: 10px 5px;
            text-align: left;
            font-size: 11px;
            font-weight: bold;
        }
        table td {
            padding: 8px 5px;
            border-bottom: 1px solid #ddd;
            font-size: 10px;
        }
        table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        table tbody tr:hover {
            background-color: #e8f4f8;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
            display: inline-block;
        }
        .badge-success {
            background-color: #27ae60;
            color: white;
        }
        .badge-warning {
            background-color: #f39c12;
            color: white;
        }
        .badge-danger {
            background-color: #e74c3c;
            color: white;
        }
        .total-section {
            background-color: #2ecc71;
            color: white;
            padding: 15px;
            text-align: center;
            margin-top: 20px;
            border-radius: 5px;
        }
        .total-section .label {
            font-size: 14px;
            margin-bottom: 5px;
        }
        .total-section .amount {
            font-size: 28px;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #7f8c8d;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        @media print {
            body {
                margin: 10px;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Encabezado -->
    <div class="header">
        <h1>LISTA DE PAGOS</h1>
        <div class="info">
            Generado el {{ now()->format('d/m/Y H:i:s') }}
        </div>
    </div>

    <!-- Filtros Aplicados -->
    @if($request->has('fecha_desde') || $request->has('fecha_hasta') || $request->has('cliente') || $request->has('tipo_pago') || $request->has('estado'))
    <div class="filters">
        <h3>Filtros Aplicados:</h3>
        @if($request->fecha_desde)
            <p><strong>Desde:</strong> {{ \Carbon\Carbon::parse($request->fecha_desde)->format('d/m/Y') }}</p>
        @endif
        @if($request->fecha_hasta)
            <p><strong>Hasta:</strong> {{ \Carbon\Carbon::parse($request->fecha_hasta)->format('d/m/Y') }}</p>
        @endif
        @if($request->tipo_pago)
            <p><strong>Método de Pago:</strong> {{ ucfirst($request->tipo_pago) }}</p>
        @endif
        @if($request->estado)
            <p><strong>Estado:</strong> {{ ucfirst($request->estado) }}</p>
        @endif
    </div>
    @endif

    <!-- Tabla de Pagos -->
    <table>
        <thead>
            <tr>
                <th style="width: 5%;">ID</th>
                <th style="width: 12%;">Fecha</th>
                <th style="width: 20%;">Cliente</th>
                <th style="width: 15%;">Concepto</th>
                <th style="width: 12%;" class="text-right">Monto</th>
                <th style="width: 15%;">Método</th>
                <th style="width: 10%;" class="text-center">Estado</th>
                <th style="width: 11%;">Referencia</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pagos as $pago)
                <tr>
                    <td>{{ $pago->id }}</td>
                    <td>{{ $pago->fecha_pago->format('d/m/Y H:i') }}</td>
                    <td>
                        @if($pago->deuda && $pago->deuda->contrato && $pago->deuda->contrato->cliente)
                            {{ $pago->deuda->contrato->cliente->nombre }} {{ $pago->deuda->contrato->cliente->apellido }}
                        @else
                            N/A
                        @endif
                    </td>
                    <td>
                        @if($pago->deuda)
                            {{ \Str::limit($pago->deuda->concepto, 30) }}
                        @else
                            N/A
                        @endif
                    </td>
                    <td class="text-right"><strong>Bs {{ number_format($pago->monto, 2) }}</strong></td>
                    <td>{{ ucfirst($pago->metodo_pago ?? 'N/A') }}</td>
                    <td class="text-center">
                        <span class="badge badge-{{ 
                            $pago->estado == 'verificado' ? 'success' : 
                            ($pago->estado == 'pendiente' ? 'warning' : 'danger') 
                        }}">
                            {{ ucfirst($pago->estado) }}
                        </span>
                    </td>
                    <td>{{ $pago->numero_referencia ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">No hay pagos registrados</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Total -->
    <div class="total-section">
        <div class="label">TOTAL DE PAGOS</div>
        <div class="amount">Bs {{ number_format($total, 2) }}</div>
        <div style="margin-top: 5px; font-size: 12px;">
            {{ $pagos->count() }} {{ $pagos->count() == 1 ? 'pago registrado' : 'pagos registrados' }}
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p><strong>Sistema de Gestión de Pagos</strong></p>
        <p>Este documento es generado automáticamente y tiene validez como reporte oficial</p>
    </div>

    <!-- Botón de impresión -->
    <div class="no-print" style="text-align: center; margin: 20px;">
        <button onclick="window.print()" style="background-color: #3498db; color: white; border: none; padding: 12px 30px; font-size: 16px; border-radius: 5px; cursor: pointer;">
            Imprimir / Guardar como PDF
        </button>
        <button onclick="window.close()" style="background-color: #95a5a6; color: white; border: none; padding: 12px 30px; font-size: 16px; border-radius: 5px; cursor: pointer; margin-left: 10px;">
            Cerrar
        </button>
    </div>

    <script>
        // Auto abrir diálogo de impresión (opcional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
