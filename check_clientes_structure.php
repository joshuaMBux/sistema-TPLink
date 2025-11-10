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

try {
    echo "=== ESTRUCTURA DE LA TABLA CLIENTES ===\n";
    $columns = Capsule::schema()->getColumnListing('clientes');
    foreach($columns as $column) {
        echo "- $column\n";
    }
    
    echo "\n=== INFORMACIÓN DETALLADA DE COLUMNAS ===\n";
    $db = Capsule::connection()->getPdo();
    $stmt = $db->query("PRAGMA table_info(clientes)");
    $info = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach($info as $col) {
        echo sprintf("Columna: %-20s Tipo: %-15s NotNull: %-5s Default: %-10s PK: %s\n", 
            $col['name'], 
            $col['type'], 
            $col['notnull'] ? 'Sí' : 'No',
            $col['dflt_value'] ?? 'NULL',
            $col['pk'] ? 'Sí' : 'No'
        );
    }
    
    echo "\n=== VERIFICAR SI EXISTE LA TABLA PLAN_INTERNETS ===\n";
    try {
        $planTables = Capsule::schema()->hasTable('plan_internets') ? 'SÍ' : 'NO';
        echo "Tabla plan_internets existe: $planTables\n";
        
        if (!Capsule::schema()->hasTable('plan_internets')) {
            echo "Verificando otras variantes de nombre:\n";
            $tables = $db->query("SELECT name FROM sqlite_master WHERE type='table' AND name LIKE '%plan%'")->fetchAll(PDO::FETCH_COLUMN);
            if(empty($tables)) {
                echo "No se encontraron tablas con 'plan' en el nombre\n";
            } else {
                foreach($tables as $table) {
                    echo "- $table\n";
                }
            }
        }
        
    } catch (Exception $e) {
        echo "Error verificando plan_internets: " . $e->getMessage() . "\n";
    }
    
    echo "\n=== VERIFICAR FOREIGN KEYS EN CLIENTES ===\n";
    $stmt = $db->query("PRAGMA foreign_key_list(clientes)");
    $fks = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if(empty($fks)) {
        echo "No hay foreign keys definidas en la tabla clientes\n";
    } else {
        foreach($fks as $fk) {
            echo sprintf("FK: %s -> %s.%s\n", $fk['from'], $fk['table'], $fk['to']);
        }
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
?>