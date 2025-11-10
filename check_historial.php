<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    echo "=== Estructura de historial_deuda ===" . PHP_EOL;
    
    $columns = DB::select("PRAGMA table_info(historial_deuda)");
    
    foreach ($columns as $column) {
        echo "- {$column->name} ({$column->type})" . PHP_EOL;
    }
    
} catch(Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . PHP_EOL;
}