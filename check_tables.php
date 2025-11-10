<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    echo "=== Verificando Tablas ===" . PHP_EOL;
    
    $tables = DB::select('SELECT name FROM sqlite_master WHERE type="table" AND name LIKE "%pago%"');
    
    foreach ($tables as $table) {
        echo "- Tabla: " . $table->name . PHP_EOL;
        
        // Mostrar estructura
        $columns = DB::select("PRAGMA table_info($table->name)");
        foreach ($columns as $column) {
            echo "  - {$column->name} ({$column->type})" . PHP_EOL;
        }
        echo PHP_EOL;
    }
    
} catch(Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . PHP_EOL;
}