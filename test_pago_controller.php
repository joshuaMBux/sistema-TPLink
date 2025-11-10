<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Http\Controllers\PagoController;
use Illuminate\Http\Request;

try {
    echo "=== Probando PagoController::procesarPago ===" . PHP_EOL;
    
    // Crear una petición simulada
    $data = [
        'deuda_id' => 1,
        'tipo_pago' => 'efectivo',
        'monto' => 25000.00
    ];
    
    $request = Request::create('/pagos/procesar', 'POST', $data);
    $request->headers->set('Content-Type', 'application/json');
    $request->headers->set('X-CSRF-TOKEN', 'test-token');
    
    // Simular usuario autenticado
    $user = App\Models\User::first();
    if ($user) {
        app('auth')->login($user);
        echo "Usuario autenticado: " . $user->name . PHP_EOL;
    } else {
        echo "⚠️ No hay usuarios en el sistema" . PHP_EOL;
    }
    
    app()->instance('request', $request);
    
    $controller = new PagoController();
    $response = $controller->procesarPago($request);
    
    echo "✅ Respuesta del controlador:" . PHP_EOL;
    echo $response->getContent() . PHP_EOL;
    
} catch(Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . PHP_EOL;
    echo "Archivo: " . $e->getFile() . ":" . $e->getLine() . PHP_EOL;
    echo "Trace:" . PHP_EOL;
    echo $e->getTraceAsString() . PHP_EOL;
}