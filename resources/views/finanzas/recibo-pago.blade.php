<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recibo de Pago #{{ $pago->id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #333;
        }
        .recibo-container {
            max-width: 800px;
            margin: 0 auto;
            border: 2px solid #000;
            padding: 30px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            color: #2c3e50;
        }
        .header .numero-recibo {
            font-size: 18px;
            color: #7f8c8d;
            margin-top: 5px;
        }
        .info-section {
            margin-bottom: 25px;
        }
        .info-section h3 {
            background-color: #3498db;
            color: white;
            padding: 8px 12px;
            margin: 0 0 15px 0;
            font-size: 16px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .info-item {
            display: flex;
            padding: 8px 0;
        }
        .info-item label {
            font-weight: bold;
            min-width: 140px;
            color: #555;
        }
        .info-item span {
            color: #000;
        }
        .monto-total {
            background-color: #2ecc71;
            color: white;
            padding: 20px;
            text-align: center;
            margin: 30px 0;
            border-radius: 5px;
        }
        .monto-total .label {
            font-size: 16px;
            margin-bottom: 5px;
        }
        .monto-total .valor {
            font-size: 36px;
            font-weight: bold;
        }
        .observaciones {
            background-color: #f8f9fa;
            padding: 15px;
            border-left: 4px solid #3498db;
            margin: 20px 0;
        }
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 2px solid #000;
            text-align: center;
            font-size: 12px;
            color: #7f8c8d;
        }
        .firma {
            margin-top: 60px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            text-align: center;
        }
        .firma-linea {
            border-top: 2px solid #000;
            padding-top: 5px;
            margin-top: 40px;
            font-weight: bold;
        }
        @media print {
            body {
                margin: 0;
            }
            .recibo-container {
                border: none;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="recibo-container">
        <!-- Encabezado -->
        <div class="header">
            <h1>RECIBO DE PAGO</h1>
            <div class="numero-recibo">Nº {{ str_pad($pago->id, 8, '0', STR_PAD_LEFT) }}</div>
            <div style="margin-top: 10px; font-size: 14px;">
                Fecha de emisión: {{ now()->format('d/m/Y H:i') }}
            </div>
        </div>

        <!-- Información del Cliente -->
        <div class="info-section">
            <h3>Datos del Cliente</h3>
            <div class="info-grid">
                @if($pago->deuda && $pago->deuda->contrato && $pago->deuda->contrato->cliente)
                <div class="info-item">
                    <label>Nombre:</label>
                    <span>{{ $pago->deuda->contrato->cliente->nombre }} {{ $pago->deuda->contrato->cliente->apellido }}</span>
                </div>
                <div class="info-item">
                    <label>CI/NIT:</label>
                    <span>{{ $pago->deuda->contrato->cliente->ci ?? 'N/A' }}</span>
                </div>
                <div class="info-item">
                    <label>Teléfono:</label>
                    <span>{{ $pago->deuda->contrato->cliente->telefono ?? 'N/A' }}</span>
                </div>
                <div class="info-item">
                    <label>Dirección:</label>
                    <span>{{ $pago->deuda->contrato->cliente->direccion ?? 'N/A' }}</span>
                </div>
                @endif
            </div>
        </div>

        <!-- Información del Pago -->
        <div class="info-section">
            <h3>Detalles del Pago</h3>
            <div class="info-grid">
                <div class="info-item">
                    <label>Fecha de Pago:</label>
                    <span>{{ $pago->fecha_pago->format('d/m/Y H:i') }}</span>
                </div>
                <div class="info-item">
                    <label>Método de Pago:</label>
                    <span>{{ ucfirst($pago->metodo_pago ?? 'N/A') }}</span>
                </div>
                @if($pago->numero_referencia)
                <div class="info-item">
                    <label>Nº Referencia:</label>
                    <span>{{ $pago->numero_referencia }}</span>
                </div>
                @endif
                @if($pago->banco)
                <div class="info-item">
                    <label>Banco:</label>
                    <span>{{ $pago->banco }}</span>
                </div>
                @endif
                @if($pago->deuda && $pago->deuda->contrato)
                <div class="info-item">
                    <label>Contrato:</label>
                    <span>{{ $pago->deuda->contrato->numero_contrato }}</span>
                </div>
                @endif
                @if($pago->deuda)
                <div class="info-item">
                    <label>Concepto:</label>
                    <span>{{ $pago->deuda->concepto }}</span>
                </div>
                @endif
                <div class="info-item">
                    <label>Estado:</label>
                    <span style="font-weight: bold; color: {{ $pago->estado == 'verificado' ? '#2ecc71' : '#f39c12' }}">
                        {{ strtoupper($pago->estado) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Monto Total -->
        <div class="monto-total">
            <div class="label">MONTO PAGADO</div>
            <div class="valor">Bs {{ number_format($pago->monto, 2) }}</div>
        </div>

        <!-- Observaciones -->
        @if($pago->observaciones)
        <div class="observaciones">
            <strong>Observaciones:</strong><br>
            {{ $pago->observaciones }}
        </div>
        @endif

        <!-- Firmas -->
        <div class="firma">
            <div>
                <div class="firma-linea">RECIBÍ CONFORME</div>
                <div style="font-size: 12px; margin-top: 5px;">Cliente</div>
            </div>
            <div>
                <div class="firma-linea">ENTREGADO POR</div>
                <div style="font-size: 12px; margin-top: 5px;">
                    {{ $pago->usuario->name ?? 'Sistema' }}
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>Sistema de Gestión de Pagos</strong></p>
            <p>Este recibo es válido como comprobante de pago</p>
            <p>Recibo generado automáticamente el {{ now()->format('d/m/Y H:i:s') }}</p>
        </div>
    </div>

    <!-- Botón de impresión (no se imprime) -->
    <div class="no-print" style="text-align: center; margin: 20px;">
        <button onclick="window.print()" style="background-color: #3498db; color: white; border: none; padding: 12px 30px; font-size: 16px; border-radius: 5px; cursor: pointer;">
            <i class="fas fa-print"></i> Imprimir Recibo
        </button>
        <button onclick="window.close()" style="background-color: #95a5a6; color: white; border: none; padding: 12px 30px; font-size: 16px; border-radius: 5px; cursor: pointer; margin-left: 10px;">
            Cerrar
        </button>
    </div>

    <script>
        // Auto imprimir al cargar (opcional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
