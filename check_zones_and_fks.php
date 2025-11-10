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

echo "=== VERIFICAR ZONAS DISPONIBLES ===\n";
try {
    $zonas = Capsule::table('zonas')->select('id', 'nombre')->get();
    echo "Total zonas: " . count($zonas) . "\n";
    
    foreach($zonas as $zona) {
        echo "ID: {$zona->id}, Nombre: {$zona->nombre}\n";
    }
    
    if(count($zonas) == 0) {
        echo "No hay zonas registradas\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\n=== VERIFICAR SI EL ERROR VIENE DE OTRA TABLA ===\n";

// Verificar si hay alguna tabla que haga referencia a plan_internets incorrectamente
$db = Capsule::connection()->getPdo();

// Buscar todas las foreign keys que podrían estar causando el problema
echo "Buscando foreign keys problemáticas...\n";

try {
    $tables = $db->query("SELECT name FROM sqlite_master WHERE type='table'")->fetchAll(PDO::FETCH_COLUMN);
    
    foreach($tables as $table) {
        $fks = $db->query("PRAGMA foreign_key_list($table)")->fetchAll(PDO::FETCH_ASSOC);
        
        foreach($fks as $fk) {
            if($fk['table'] == 'plan_internets') {
                echo "⚠️ ENCONTRADA FK PROBLEMÁTICA: {$table}.{$fk['from']} -> {$fk['table']}.{$fk['to']}\n";
            }
        }
    }
    
    echo "Búsqueda completada.\n";
    
} catch (Exception $e) {
    echo "Error verificando foreign keys: " . $e->getMessage() . "\n";
}
?>