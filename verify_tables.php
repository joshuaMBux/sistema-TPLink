<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    echo "=== Verificando Estructura de Base de Datos ===" . PHP_EOL;
    
    $tables = ['pagos', 'deudas', 'configuraciones_pago', 'historial_deuda'];
    
    foreach ($tables as $table) {
        $exists = Schema::hasTable($table);
        echo "Tabla '$table': " . ($exists ? "✅ SÍ" : "❌ NO") . PHP_EOL;
    }
    
    // Si la tabla pagos no existe, mostrar las tablas que sí existen
    if (!Schema::hasTable('pagos')) {
        echo PHP_EOL . "=== Tablas existentes relacionadas con pagos ===" . PHP_EOL;
        $allTables = DB::select('SHOW TABLES');
        foreach ($allTables as $table) {
            $tableName = array_values((array)$table)[0];
            if (strpos(strtolower($tableName), 'pago') !== false) {
                echo "- $tableName" . PHP_EOL;
            }
        }
    }
    
} catch(Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . PHP_EOL;
}