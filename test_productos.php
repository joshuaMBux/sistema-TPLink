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

echo "=== TESTING PRODUCTOS TABLE ===\n";

try {
    // Verificar si existe la tabla productos
    $productos = Capsule::table('productos')->limit(5)->get();
    echo "Productos encontrados: " . count($productos) . "\n";
    
    foreach($productos as $producto) {
        echo "ID: {$producto->id}, Nombre: {$producto->nombre}, Código: {$producto->codigo}\n";
    }
    
    // Verificar primer producto
    $primerProducto = Capsule::table('productos')->first();
    if($primerProducto) {
        echo "\nPrimer producto ID: {$primerProducto->id}\n";
        echo "URL esperada: /inventario/{$primerProducto->id}\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>