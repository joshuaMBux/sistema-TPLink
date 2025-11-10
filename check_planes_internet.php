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
    echo "=== VERIFICAR TABLA PLANES_INTERNET ===\n";
    
    $hasPlanes = Capsule::schema()->hasTable('planes_internet');
    echo "Tabla planes_internet existe: " . ($hasPlanes ? 'SÍ' : 'NO') . "\n";
    
    if($hasPlanes) {
        echo "\n=== ESTRUCTURA DE PLANES_INTERNET ===\n";
        $columns = Capsule::schema()->getColumnListing('planes_internet');
        foreach($columns as $column) {
            echo "- $column\n";
        }
        
        echo "\n=== REGISTROS EN PLANES_INTERNET ===\n";
        $count = Capsule::table('planes_internet')->count();
        echo "Total registros: $count\n";
        
        if($count > 0) {
            $planes = Capsule::table('planes_internet')->limit(5)->get();
            foreach($planes as $plan) {
                echo "ID: {$plan->id}, Nombre: " . ($plan->nombre ?? 'N/A') . "\n";
            }
        }
    }
    
    echo "\n=== VERIFICAR CLIENTES CON PLAN_INTERNET_ID ===\n";
    $clientesConPlan = Capsule::table('clientes')
        ->whereNotNull('plan_internet_id')
        ->count();
    echo "Clientes con plan_internet_id: $clientesConPlan\n";
    
    if($clientesConPlan > 0) {
        $ejemplos = Capsule::table('clientes')
            ->whereNotNull('plan_internet_id')
            ->select('id', 'nombre', 'plan_internet_id')
            ->limit(3)
            ->get();
        
        foreach($ejemplos as $cliente) {
            echo "Cliente ID: {$cliente->id}, Nombre: {$cliente->nombre}, Plan ID: {$cliente->plan_internet_id}\n";
        }
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>