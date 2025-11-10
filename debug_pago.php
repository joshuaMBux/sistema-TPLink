<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Http\Controllers\PagoController;
use Illuminate\Http\Request;

try {
    echo "=== Probando PagoController Completo ===" . PHP_EOL;
    
    // Autenticar usuario
    $user = App\Models\User::first();
    if ($user) {
        app('auth')->login($user);
        echo "✅ Usuario: {$user->name}" . PHP_EOL;
    }
    
    // Datos de prueba
    $data = [
        '_token' => 'test-token',
        'deuda_id' => '4',
        'tipo_pago' => 'efectivo',
        'monto' => '25000.00'
    ];
    
    echo "Datos enviados:" . PHP_EOL;
    print_r($data);
    
    // Crear request
    $request = Request::create('/pagos/procesar', 'POST', $data);
    app()->instance('request', $request);
    
    // Ejecutar
    $controller = new PagoController();
    $response = $controller->procesarPago($request);
    
    echo "✅ Status: " . $response->getStatusCode() . PHP_EOL;
    echo "✅ Respuesta: " . $response->getContent() . PHP_EOL;
    
} catch(Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . PHP_EOL;
    echo "Línea: " . $e->getLine() . PHP_EOL;
    echo "Archivo: " . $e->getFile() . PHP_EOL;
    
    // Mostrar el trace más específico
    $trace = $e->getTrace();
    foreach (array_slice($trace, 0, 3) as $i => $step) {
        if (isset($step['file']) && strpos($step['file'], 'app/') !== false) {
            echo "  [$i] {$step['file']}:{$step['line']}" . PHP_EOL;
            if (isset($step['function'])) {
                echo "      Función: {$step['function']}" . PHP_EOL;
            }
        }
    }
}