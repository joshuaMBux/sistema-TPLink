<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Http\Request;
use App\Http\Controllers\PagoController;

try {
    echo "=== Probando endpoint /pagos/procesar ===" . PHP_EOL;
    
    // Autenticar usuario
    $user = App\Models\User::first();
    if ($user) {
        app('auth')->login($user);
        echo "✅ Usuario autenticado: {$user->name}" . PHP_EOL;
    }
    
    // Crear request simulado
    $data = [
        '_token' => 'test-token',
        'deuda_id' => '1',
        'tipo_pago' => 'efectivo',
        'monto' => '100.00'
    ];
    
    $request = Request::create('/pagos/procesar', 'POST', $data);
    $request->headers->set('Content-Type', 'application/x-www-form-urlencoded');
    
    app()->instance('request', $request);
    
    // Ejecutar controlador
    $controller = new PagoController();
    $response = $controller->procesarPago($request);
    
    echo "✅ Status Code: " . $response->getStatusCode() . PHP_EOL;
    echo "✅ Respuesta: " . $response->getContent() . PHP_EOL;
    
} catch (\Illuminate\Validation\ValidationException $e) {
    echo "❌ Error de validación:" . PHP_EOL;
    foreach ($e->errors() as $field => $errors) {
        echo "  - $field: " . implode(', ', $errors) . PHP_EOL;
    }
} catch(Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . PHP_EOL;
    echo "Archivo: " . $e->getFile() . ":" . $e->getLine() . PHP_EOL;
}