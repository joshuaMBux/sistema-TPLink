<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Columnas de la tabla proveedores ===\n\n";

$columns = DB::select('PRAGMA table_info(proveedores)');

foreach($columns as $col) {
    echo "- {$col->name} ({$col->type})\n";
}
