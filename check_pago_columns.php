<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$pago = App\Models\Pago::first();
if ($pago) {
    echo "Columnas disponibles:\n";
    foreach ($pago->getAttributes() as $key => $value) {
        echo "- $key: " . (is_null($value) ? 'NULL' : substr($value, 0, 50)) . "\n";
    }
}
