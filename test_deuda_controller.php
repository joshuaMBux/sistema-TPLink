<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Http\Controllers\DeudaController;
use Illuminate\Http\Request;

try {
    echo "Probando DeudaController::show(1)" . PHP_EOL;
    
    $controller = new DeudaController();
    
    // Simular una petición
    $request = Request::create('/deudas/1', 'GET');
    app()->instance('request', $request);
    
    $result = $controller->show(1);
    
    echo "✅ El método show() funciona correctamente" . PHP_EOL;
    echo "Tipo de resultado: " . get_class($result) . PHP_EOL;
    
} catch(Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . PHP_EOL;
    echo "Archivo: " . $e->getFile() . ":" . $e->getLine() . PHP_EOL;
    echo "Trace: " . PHP_EOL;
    echo $e->getTraceAsString() . PHP_EOL;
}