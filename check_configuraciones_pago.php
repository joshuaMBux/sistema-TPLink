<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$columns = DB::select('PRAGMA table_info(configuraciones_pago)');

echo "Estructura de configuraciones_pago:\n";
echo "==================================\n";
foreach($columns as $col) {
    echo $col->name . ' - ' . $col->type . "\n";
}
