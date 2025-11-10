<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Deudas y Pagos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        .section {
            margin-bottom: 30px;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
        }
        .section h2 {
            color: #007bff;
            margin-bottom: 15px;
        }
        .feature {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        .feature .icon {
            color: #28a745;
            margin-right: 10px;
            font-weight: bold;
        }
        .payment-methods {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .payment-method {
            background: white;
            padding: 20px;
            border-radius: 8px;
            border: 2px solid #e9ecef;
        }
        .payment-method h3 {
            color: #495057;
            margin-bottom: 10px;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #007bff;
        }
        .stat-number {
            font-size: 2em;
            font-weight: bold;
            color: #007bff;
        }
        .stat-label {
            color: #6c757d;
            font-size: 0.9em;
        }
        .actions {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        .btn-primary {
            background-color: #007bff;
            color: white;
        }
        .btn-success {
            background-color: #28a745;
            color: white;
        }
        .btn-info {
            background-color: #17a2b8;
            color: white;
        }
        .btn:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🏢 Sistema de Deudas y Pagos</h1>
        
        <div class="section">
            <h2>✨ Características Implementadas</h2>
            <div class="feature">
                <span class="icon">✓</span>
                <span>Contratos muestran nombre completo del cliente</span>
            </div>
            <div class="feature">
                <span class="icon">✓</span>
                <span>Generación automática de deudas mensuales</span>
            </div>
            <div class="feature">
                <span class="icon">✓</span>
                <span>Conversión automática de deudas a facturas</span>
            </div>
            <div class="feature">
                <span class="icon">✓</span>
                <span>Múltiples métodos de pago disponibles</span>
            </div>
            <div class="feature">
                <span class="icon">✓</span>
                <span>Sistema de verificación de pagos</span>
            </div>
            <div class="feature">
                <span class="icon">✓</span>
                <span>Historial completo de transacciones</span>
            </div>
        </div>
        
        <div class="section">
            <h2>💳 Métodos de Pago Disponibles</h2>
            <div class="payment-methods">
                <div class="payment-method">
                    <h3>💵 Efectivo</h3>
                    <p>Pago inmediato en oficina</p>
                    <p><strong>Verificación:</strong> No requerida</p>
                </div>
                <div class="payment-method">
                    <h3>🏦 Transferencia Bancaria</h3>
                    <p>Transferencia a cuenta bancaria</p>
                    <p><strong>Verificación:</strong> Requerida</p>
                    <p><strong>Comprobante:</strong> Obligatorio</p>
                </div>
                <div class="payment-method">
                    <h3>📱 QR / SINPE Móvil</h3>
                    <p>Pago por código QR</p>
                    <p><strong>Verificación:</strong> Requerida</p>
                    <p><strong>Timeout:</strong> 5 minutos</p>
                </div>
            </div>
        </div>
        
        <div class="section">
            <h2>📊 Estadísticas del Sistema</h2>
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-number" id="total-contratos">-</div>
                    <div class="stat-label">Contratos Activos</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number" id="total-deudas">-</div>
                    <div class="stat-label">Deudas Registradas</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number" id="deudas-pendientes">-</div>
                    <div class="stat-label">Deudas Pendientes</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number" id="monto-pendiente">-</div>
                    <div class="stat-label">Monto Pendiente</div>
                </div>
            </div>
        </div>
        
        <div class="section">
            <h2>🚀 Acciones Disponibles</h2>
            <div class="actions">
                <a href="/deudas" class="btn btn-primary">Ver Deudas</a>
                <a href="/pagos" class="btn btn-success">Gestionar Pagos</a>
                <a href="/contratos" class="btn btn-info">Ver Contratos</a>
                <button class="btn btn-primary" onclick="generarDeudasMensuales()">Generar Deudas Mensuales</button>
            </div>
        </div>
    </div>

    <script>
        // Función para generar deudas mensuales
        function generarDeudasMensuales() {
            if (confirm('¿Está seguro de que desea generar las deudas mensuales?')) {
                fetch('/deudas/generar-mensuales', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Deudas mensuales generadas exitosamente: ' + data.deudas_creadas + ' deudas creadas');
                        location.reload();
                    } else {
                        alert('Error al generar deudas: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al procesar la solicitud');
                });
            }
        }
        
        // Cargar estadísticas (esto sería conectado a una API real)
        document.addEventListener('DOMContentLoaded', function() {
            // Simulación de datos - en producción esto vendría de una API
            document.getElementById('total-contratos').textContent = '5';
            document.getElementById('total-deudas').textContent = '8';
            document.getElementById('deudas-pendientes').textContent = '6';
            document.getElementById('monto-pendiente').textContent = '₡245,000';
        });
    </script>
</body>
</html>
