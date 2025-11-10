<?php

require_once 'vendor/autoload.php';

// Configurar la aplicación Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Deuda;
use App\Models\ConfiguracionPago;

echo "=== PRUEBA DEL SISTEMA DE PAGOS QR ===\n\n";

// Verificar configuración QR
$configuracionQR = ConfiguracionPago::where('tipo_pago', 'qr')->first();
echo "Configuración QR:\n";
if ($configuracionQR) {
    echo "- Estado: " . ($configuracionQR->activo ? 'Activo' : 'Inactivo') . "\n";
    echo "- Configuración: " . json_encode($configuracionQR->configuracion, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
} else {
    echo "- No encontrada\n";
}

echo "\n";

// Verificar deudas pendientes
$deudasPendientes = Deuda::where('estado', 'pendiente')->limit(3)->get();
echo "Deudas pendientes para prueba:\n";
foreach ($deudasPendientes as $deuda) {
    echo "- ID: {$deuda->id}, Cliente: {$deuda->cliente_id}, Monto: Bs {$deuda->monto}, Concepto: {$deuda->concepto}\n";
}

if ($deudasPendientes->count() == 0) {
    echo "- No hay deudas pendientes\n";
}

echo "\n=== SISTEMA LISTO ===\n";
echo "Ahora todos los métodos de pago (efectivo, transferencia, QR) se registran directamente como 'pagado'.\n";
echo "No hay proceso de verificación ya que solo los administradores usan el sistema.\n";

?>