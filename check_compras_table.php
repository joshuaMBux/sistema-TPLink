<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Columnas de la tabla compras ===\n\n";

try {
    $columns = DB::select('PRAGMA table_info(compras)');
    foreach($columns as $col) {
        echo "- {$col->name} ({$col->type})\n";
    }
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "\nLa tabla 'compras' no existe.\n";
}
