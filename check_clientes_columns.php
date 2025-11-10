<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Schema;

echo "Columnas en la tabla 'clientes':\n";
$columns = Schema::getColumnListing('clientes');
foreach ($columns as $column) {
    echo "- $column\n";
}

echo "\nTotal de columnas: " . count($columns) . "\n";