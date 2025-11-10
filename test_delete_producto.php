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

echo "=== TESTING DELETE PRODUCTO ===\n";

try {
    // Crear producto de prueba
    $productoId = Capsule::table('productos')->insertGetId([
        'nombre' => 'Producto Test Delete',
        'descripcion' => 'Producto para probar eliminación',
        'codigo' => 'TEST-DELETE-001',
        'categoria' => 'Prueba',
        'marca' => 'Test',
        'modelo' => 'Delete',
        'precio_compra' => 10.00,
        'precio_venta' => 15.00,
        'stock_minimo' => 5,
        'stock_actual' => 0,
        'unidad_medida' => 'unidad',
        'proveedor_id' => 1, // Asumiendo que existe
        'ubicacion' => 'Test',
        'estado' => true,
        'fecha_registro' => '2025-11-05',
        'created_at' => '2025-11-05 21:09:09',
        'updated_at' => '2025-11-05 21:09:09'
    ]);
    
    echo "Producto de prueba creado con ID: $productoId\n";
    
    // Verificar que no tiene movimientos
    $movimientos = Capsule::table('movimientos_inventario')->where('producto_id', $productoId)->count();
    echo "Movimientos asociados: $movimientos\n";
    
    // Intentar eliminar
    $deleted = Capsule::table('productos')->where('id', $productoId)->delete();
    echo "Eliminación exitosa: $deleted filas afectadas\n";
    
    echo "✅ La eliminación funciona a nivel de base de datos\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>