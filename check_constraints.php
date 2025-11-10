<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    echo "=== Verificando restricciones de la tabla ===" . PHP_EOL;
    
    // Ver el SQL de creación de la tabla
    $sql = DB::select("SELECT sql FROM sqlite_master WHERE type='table' AND name='historial_deuda'");
    
    if ($sql) {
        echo "SQL de creación:" . PHP_EOL;
        echo $sql[0]->sql . PHP_EOL;
    }
    
    // Ver datos existentes
    echo PHP_EOL . "=== Datos existentes ===" . PHP_EOL;
    $historiales = DB::select("SELECT DISTINCT accion FROM historial_deuda");
    
    foreach ($historiales as $hist) {
        echo "- Acción: " . $hist->accion . PHP_EOL;
    }
    
} catch(Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . PHP_EOL;
}