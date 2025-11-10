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

echo "=== VERIFICAR QUÉ PRODUCTOS SE PUEDEN ELIMINAR ===\n\n";

try {
    // Obtener todos los productos
    $productos = Capsule::table('productos')->get();
    
    foreach($productos as $producto) {
        // Verificar movimientos
        $movimientos = Capsule::table('movimientos_inventario')
            ->where('producto_id', $producto->id)
            ->count();
        
        $puedeEliminar = $movimientos == 0;
        
        echo "Producto: {$producto->nombre} (ID: {$producto->id})\n";
        echo "  Stock: {$producto->stock_actual}\n";
        echo "  Movimientos: $movimientos\n";
        echo "  ¿Se puede eliminar?: " . ($puedeEliminar ? "✅ SÍ" : "❌ NO") . "\n\n";
        
        if ($puedeEliminar) {
            echo "  👆 ESTE PRODUCTO SÍ SE PUEDE ELIMINAR\n\n";
        }
    }
    
    echo "\n=== RESUMEN ===\n";
    $productosEliminables = Capsule::table('productos')
        ->leftJoin('movimientos_inventario', 'productos.id', '=', 'movimientos_inventario.producto_id')
        ->whereNull('movimientos_inventario.producto_id')
        ->select('productos.*')
        ->get();
    
    echo "Productos que se pueden eliminar: " . count($productosEliminables) . "\n";
    
    if (count($productosEliminables) > 0) {
        echo "\nLISTA DE PRODUCTOS ELIMINABLES:\n";
        foreach($productosEliminables as $producto) {
            echo "- {$producto->nombre} (ID: {$producto->id}) - Stock: {$producto->stock_actual}\n";
        }
    } else {
        echo "\n❌ NINGÚN PRODUCTO SE PUEDE ELIMINAR - Todos tienen movimientos asociados\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>