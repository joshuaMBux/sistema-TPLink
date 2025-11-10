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

echo "=== CREAR PRODUCTO DE PRUEBA PARA ELIMINAR ===\n";

try {
    $productoId = Capsule::table('productos')->insertGetId([
        'nombre' => 'Producto Test - ELIMINAR',
        'descripcion' => 'Este producto está diseñado para ser eliminado',
        'codigo' => 'TEST-ELIM-001',
        'categoria' => 'Prueba',
        'marca' => 'TestBrand',
        'modelo' => 'Eliminable',
        'precio_compra' => 1.00,
        'precio_venta' => 2.00,
        'stock_minimo' => 0,
        'stock_actual' => 0,
        'unidad_medida' => 'unidad',
        'proveedor_id' => 1,
        'ubicacion' => 'Almacén Test',
        'estado' => true,
        'fecha_registro' => '2025-11-05',
        'created_at' => '2025-11-05 21:20:00',
        'updated_at' => '2025-11-05 21:20:00'
    ]);
    
    echo "✅ Producto de prueba creado con ID: $productoId\n";
    echo "✅ Este producto NO tiene movimientos\n";
    echo "✅ Se puede eliminar desde la interfaz web\n\n";
    
    echo "📋 INSTRUCCIONES:\n";
    echo "1. Ve al inventario principal\n";
    echo "2. Busca el producto 'Producto Test - ELIMINAR'\n";
    echo "3. Haz clic en los 3 puntos (...)\n";
    echo "4. Selecciona 'Eliminar'\n";
    echo "5. Confirma la eliminación\n";
    echo "6. ¡Debería eliminarse exitosamente! ✅\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>