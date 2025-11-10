<?php
require 'vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as Capsule;

$capsule = new Capsule;

$capsule->addConnection([
    'driver' => 'sqlite',
    'database' => __DIR__ . '/database/database.sqlite',
    'prefix' => '',
]);

$capsule->setAsGlobal();
$capsule->bootEloquent();

echo "=== VERIFICAR TABLA CONTRATOS ===\n";

try {
    $count = Capsule::table('contratos')->count();
    echo "Registros en contratos: $count\n";
    
    if($count > 0) {
        echo "\nEjemplos de contratos:\n";
        $contratos = Capsule::table('contratos')->limit(3)->get();
        foreach($contratos as $contrato) {
            echo "ID: {$contrato->id}, Cliente: {$contrato->cliente_id}, Plan: {$contrato->plan_id}\n";
        }
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>