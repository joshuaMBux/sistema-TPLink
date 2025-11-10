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

echo "=== ESTRUCTURA DE TABLA CONTRATOS ===\n";

try {
    $columns = Capsule::schema()->getColumnListing('contratos');
    echo "Columnas en contratos:\n";
    foreach($columns as $column) {
        echo "- $column\n";
    }
    
    echo "\n=== FOREIGN KEYS EN CONTRATOS ===\n";
    $db = Capsule::connection()->getPdo();
    $fks = $db->query("PRAGMA foreign_key_list(contratos)")->fetchAll(PDO::FETCH_ASSOC);
    
    foreach($fks as $fk) {
        echo "FK: {$fk['from']} -> {$fk['table']}.{$fk['to']}\n";
    }
    
    echo "\n=== DATOS CONTRATOS (3 primeros) ===\n";
    $contratos = Capsule::table('contratos')->limit(3)->get();
    foreach($contratos as $contrato) {
        $props = get_object_vars($contrato);
        echo "Contrato ID {$contrato->id}: ";
        foreach($props as $key => $value) {
            if(strpos($key, 'plan') !== false) {
                echo "$key = $value, ";
            }
        }
        echo "\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>