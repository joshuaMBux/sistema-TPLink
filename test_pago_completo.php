<?php

require_once 'vendor/autoload.php';

// Configurar la aplicación Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Deuda;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

echo "=== PRUEBA FINAL DEL SISTEMA DE PAGOS ===\n\n";

// Simular autenticación
$admin = User::first();
if ($admin) {
    Auth::login($admin);
    echo "✅ Usuario autenticado: {$admin->name}\n";
} else {
    echo "❌ No se encontró usuario administrador\n";
    exit;
}

// Obtener una deuda pendiente
$deuda = Deuda::where('estado', 'pendiente')->first();
if (!$deuda) {
    echo "❌ No hay deudas pendientes para probar\n";
    exit;
}

echo "✅ Deuda encontrada: ID {$deuda->id}, Monto: Bs {$deuda->monto}\n";

// Simular un pago QR
echo "\nProbando pago QR...\n";
try {
    $request = new \Illuminate\Http\Request([
        'deuda_id' => $deuda->id,
        'tipo_pago' => 'qr',
        'monto' => $deuda->monto,
        'observaciones' => 'Pago de prueba QR'
    ]);
    
    $controller = new \App\Http\Controllers\PagoController();
    $response = $controller->procesarPago($request);
    $data = json_decode($response->getContent(), true);
    
    if ($data['success']) {
        echo "✅ Pago QR procesado exitosamente!\n";
        echo "- Pago ID: {$data['pago_id']}\n";
        echo "- Requiere verificación: " . ($data['requiere_verificacion'] ? 'SÍ' : 'NO') . "\n";
        
        // Verificar que la deuda se marcó como pagada
        $deuda->refresh();
        echo "- Estado de deuda: {$deuda->estado}\n";
        
    } else {
        echo "❌ Error en pago: " . $data['error'] . "\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error al procesar pago: " . $e->getMessage() . "\n";
    echo "Archivo: " . $e->getFile() . " Línea: " . $e->getLine() . "\n";
}

echo "\n=== PRUEBA COMPLETADA ===\n";

?>