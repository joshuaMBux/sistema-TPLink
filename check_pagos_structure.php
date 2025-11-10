<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    echo "=== Estructura de Tabla PAGOS ===" . PHP_EOL;
    
    $columns = DB::select("PRAGMA table_info(pagos)");
    
    foreach ($columns as $column) {
        echo "- {$column->name} ({$column->type})" . PHP_EOL;
    }
    
} catch(Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . PHP_EOL;
}