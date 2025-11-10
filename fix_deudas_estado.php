<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    echo "=== Estado de las Deudas ===" . PHP_EOL;
    
    $deudas = App\Models\Deuda::all();
    
    foreach ($deudas as $deuda) {
        echo "ID: {$deuda->id} - Cliente: {$deuda->nombre_cliente} - Estado: {$deuda->estado} - Monto: Bs {$deuda->monto}" . PHP_EOL;
    }
    
    echo PHP_EOL . "=== Cambiando todas las deudas a 'pendiente' ===" . PHP_EOL;
    
    App\Models\Deuda::where('estado', '!=', 'pendiente')->update(['estado' => 'pendiente']);
    
    echo "✅ Todas las deudas ahora están en estado 'pendiente'" . PHP_EOL;
    
} catch(Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . PHP_EOL;
}