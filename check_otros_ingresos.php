<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$columns = DB::select('PRAGMA table_info(otros_ingresos)');

echo "Estructura de otros_ingresos:\n";
echo "==================================\n";
foreach($columns as $col) {
    echo $col->name . ' - ' . $col->type . ' - ' . ($col->notnull ? 'NOT NULL' : 'NULL') . "\n";
}

echo "\n\nConstraints:\n";
echo "==================================\n";
$constraints = DB::select("SELECT sql FROM sqlite_master WHERE type='table' AND name='otros_ingresos'");
foreach($constraints as $c) {
    echo $c->sql . "\n";
}
